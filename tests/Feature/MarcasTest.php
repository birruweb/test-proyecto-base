<?php

namespace Tests\Feature;

use App\Filament\Actions\InfoRegistroAction;
use App\Filament\Resources\Marcas\Pages\ManageMarcas;
use App\Models\Marca;
use App\Models\User;
use Filament\Actions\CreateAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class MarcasTest extends TestCase
{
    use RefreshDatabase;

    public function test_sin_permiso_no_se_puede_entrar(): void
    {
        $this->entrar(User::factory()->con(['usuarios' => ['ver']])->create());
        $this->get('/admin/marcas')->assertForbidden();
    }

    public function test_crud_de_marcas(): void
    {
        $usuario = $this->entrar(User::factory()->con(['marcas' => ['ver', 'crear', 'editar', 'eliminar']])->create());
        $this->get('/admin/marcas')->assertOk();

        Livewire::test(ManageMarcas::class)
            ->callAction(CreateAction::class, ['descripcion' => str_repeat('a', 151)])
            ->assertHasFormErrors(['descripcion' => 'max']);

        Livewire::test(ManageMarcas::class)
            ->callAction(CreateAction::class, ['descripcion' => 'Sony'])
            ->assertHasNoFormErrors();

        $marca = Marca::sole();
        $this->assertTrue($marca->activo);
        $this->assertSame($usuario->id, $marca->creado_por);

        Livewire::test(ManageMarcas::class)
            ->callAction($this->enFila('edit', $marca), ['activo' => false])
            ->assertHasNoFormErrors();
        $this->assertFalse($marca->refresh()->activo);
        $this->assertSame($usuario->id, $marca->modificado_por);

        Livewire::test(ManageMarcas::class)
            ->mountAction($this->enFila(InfoRegistroAction::getDefaultName(), $marca))
            ->assertMountedActionModalSee($usuario->name);

        Livewire::test(ManageMarcas::class)->callAction($this->enFila('delete', $marca));
        $this->assertModelMissing($marca);
    }

    public function test_exportar_marcas_a_excel_respeta_los_filtros(): void
    {
        Marca::create(['descripcion' => 'Sony', 'activo' => true]);
        Marca::create(['descripcion' => 'Nokia', 'activo' => false]);
        $this->entrar(User::factory()->con(['marcas' => ['ver']])->create());

        $descarga = Livewire::test(ManageMarcas::class)
            ->filterTable('activo', true)
            ->callAction('exportar')
            ->assertFileDownloaded('marcas-'.now()->format('Y-m-d').'.xlsx')
            ->effects['download'];

        $hoja = $this->hojaDeExcel($descarga);
        $this->assertStringContainsString('Sony', $hoja);
        $this->assertStringNotContainsString('Nokia', $hoja);
    }
}
