<?php

namespace App\Filament\Resources\Countries\Schemas;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nombre')
                    ->required(),
                TextInput::make('iso2')
                    ->label('ISO2')
                    ->required(),
                TextInput::make('iso3')
                    ->label('ISO3')
                    ->required(),
                TextInput::make('numeric_code')
                    ->label('Código Area'),
                TextInput::make('phonecode')
                    ->label('Código Telefónico')
                    ->tel(),
                TextInput::make('capital')
                    ->label('Capital'),
                TextInput::make('currency')
                    ->label('Moneda'),
                TextInput::make('currency_name')
                    ->label('Nombre Moneda'),
                TextInput::make('currency_symbol')
                    ->label('Símbolo Moneda'),
                TextInput::make('tld')
                    ->label('TLD'),
                TextInput::make('native')
                    ->label('Nativo'),
                TextInput::make('region')
                    ->label('Region'),
                TextInput::make('subregion')
                    ->label('Subregion'),
                Repeater::make('timezones')
                    ->label('Zonas Horarias')
                    ->schema([
                        TextInput::make('tzName')
                            ->label('Zona Horaria')
                    ])
                    ->addable(false)
                    ->columnSpanFull(),
                KeyValue::make('translations')
                    ->label('Traducciones')
                    ->valueLabel('nombre') 
                    ->keyLabel('Abreviatura')
                    ->columnSpanFull(),
                TextInput::make('latitude')
                    ->label('Latitud')
                    ->numeric(),
                TextInput::make('longitude')
                    ->label('Longitud')
                    ->numeric(),
                TextInput::make('emoji')
                    ->label('Emoji'),
                TextInput::make('emojiU')
                    ->label('EmojiU'),
                Toggle::make('flag')
                    ->label('Bandera')
                    ->required(),
                Toggle::make('is_active')
                    ->label('Activo')
                    ->required(),
            ]);
    }
}
