<?php

namespace App\Filament\Resources\States\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;


class StateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->relationship('country', 'name')
                    ->label('Elija un País') 
                    ->searchable()
                    ->loadingMessage('Cargando Países...')
                    ->noSearchResultsMessage('No se encontraron el Pais.')
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->label('Nombre del Estado')
                    ->required(),
                TextInput::make('latitude')
                    ->label('Latitud')
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Longitud')
                    ->numeric(),
                Toggle::make('is_active')
                    ->label('¿Está Activo?')
                    ->required(),
            ]);
    }
}
