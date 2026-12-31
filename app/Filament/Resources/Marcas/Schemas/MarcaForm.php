<?php

namespace App\Filament\Resources\Marcas\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MarcaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                TextInput::make('descripcion')
                    ->label('Descripción')
                    ->required()
                    ->maxLength(150),
                Toggle::make('activo')
                    ->default(true),
            ]);
    }
}
