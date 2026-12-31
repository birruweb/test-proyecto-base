<?php

namespace App\Policies;

use App\Enums\Modulo;

class MarcaPolicy extends ModuloPolicy
{
    protected function modulo(): Modulo
    {
        return Modulo::Marcas;
    }
}
