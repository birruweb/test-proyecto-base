<?php

namespace App\Models;

use App\Models\Concerns\RegistraAutor;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['descripcion', 'activo'])]
class Marca extends Model
{
    use RegistraAutor;

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}
