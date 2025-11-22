<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Illuminate\Support\Collection;
use App\Models\State;
use App\Models\City;


class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información del empleado')
                ->description('Datos completos del empleado')
                ->icon('heroicon-o-user')
                ->columnSpanFull()
                ->columns(3)
                ->schema([
                    TextInput::make('name')
                        ->label('Nombre')
                        ->required(),
                    TextInput::make('email')
                        ->label('Email')
                        ->required(),
                    TextInput::make('password')
                        ->label('Contraseña')
                        ->password()
                        ->visibleOn('create')
                        ->hiddenOn('edit')
                        ->required(),
                ]),
                Section::make('Direccion del empleado')
                ->icon('heroicon-o-map')
                ->columnSpanFull()
                ->columns(3)
                ->schema([
                    Select::make('country_id')
                        ->relationship(name: 'country', titleAttribute:'name')
                        ->searchable()
                        ->loadingMessage('Cargando pais...')
                        ->noSearchResultsMessage('No se encontro pais.')
                        ->label('País')
                        ->preload()
                        ->live()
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
                    Select::make('city_id')
                        ->options(fn($get): Collection => City:: query()
                            ->where('state_id',$get('state_id'))
                            ->pluck('name','id')
                        )
                        ->searchable()
                        ->loadingMessage('Cargando ciudad...')
                        ->noSearchResultsMessage('No se encontro la ciudad.')
                        ->label('Ciudad')
                        ->preload()
                        ->live()
                        ->required(),
                    
                    TextInput::make('address')
                        ->label('Dirección')
                        ->required(),
                ]),

            ]);
    }
}
