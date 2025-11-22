<?php

namespace App\Filament\Resources\Cities\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use App\Models\State;
use App\Models\City;
use Illuminate\Support\Collection;

class CityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('country_id')
                    ->relationship('country', 'name')
                    ->label('País')
                    ->searchable()
                    ->loadingMessage('Cargando Países...')
                    ->noSearchResultsMessage('No se encontraron el Pais.')
                    ->preload()
                    ->afterStateUpdated(function($set){
                            $set('state_id',null);
                            $set('city_id',null);
                        })
                    ->required(),
                Select::make('state_id')
                    ->options(fn($get): Collection => State:: query()
                            ->where('country_id',$get('country_id'))
                            ->pluck('name','id')
                        )
                        ->searchable()
                        ->loadingMessage('Cargando Estados...')
                        ->noSearchResultsMessage('No se encontro el Estado.')
                        ->label('Estado')
                        ->preload()
                        ->live()
                        ->afterStateUpdated(fn($set)=> $set('city_id',null))
                        ->required(),
                TextInput::make('name')
                    ->label('Ciudad')
                    ->required(),
                TextInput::make('latitude')
                    ->label('Latitud')
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Longitud')
                    ->numeric(),
                Toggle::make('is_active')
                    ->label('Activo')
                    ->required(),
            ]);
    }
}
