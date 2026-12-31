<?php

namespace App\Filament\Resources\Marcas\Pages;

use App\Filament\Actions\ExportarExcelAction;
use App\Filament\Resources\Marcas\MarcaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMarcas extends ManageRecords
{
    protected static string $resource = MarcaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportarExcelAction::make()
                ->columnas([
                    'Descripción' => 'descripcion',
                    'Activo' => 'activo',
                    'Actualizado' => 'updated_at',
                ])
                ->anchos(['Descripción' => 50, 'Activo' => 14, 'Actualizado' => 18]),
            CreateAction::make(),
        ];
    }
}
