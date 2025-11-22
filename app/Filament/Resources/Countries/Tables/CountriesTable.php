<?php

namespace App\Filament\Resources\Countries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class CountriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->searchPlaceholder('Buscar País')
            ->paginated([5,10, 25, 50,'all'])
            ->deferLoading()
            ->columns([
                TextColumn::make('name')
                    ->label('Nombre')
                    ->alignCenter()
                    ->searchable(),
                TextColumn::make('iso2')
                    ->label('ISO2')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('iso3')
                    ->label('ISO3')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('numeric_code')
                    ->label('Código Area')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),
                TextColumn::make('phonecode')
                    ->label('Código Telefónico')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('capital')  
                    ->label('Capital')
                    ->alignCenter()
                    ->searchable(),
                TextColumn::make('currency')
                    ->label('Moneda')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('currency_name')
                    ->label('Nombre Moneda')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('currency_symbol')
                    ->label('Símbolo Moneda')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('tld')
                    ->label('TLD')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('native')
                    ->label('Nativo')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('region')
                    ->label('Region')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('subregion')
                    ->label('Subregion')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('latitude')
                    ->label('Latitud')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)  
                    ->numeric()
                    ->sortable(),
                TextColumn::make('longitude')
                    ->label('Longitud')
                    ->toggleable(isToggledHiddenByDefault: true)  
                    ->alignCenter()
                    ->numeric()
                    ->sortable(),
                TextColumn::make('emoji')
                    ->label('Emoji')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                TextColumn::make('emojiU')
                    ->label('EmojiU')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true)    
                    ->searchable(),
                IconColumn::make('flag')
                    ->label('Bandera')
                    ->toggleable(isToggledHiddenByDefault: true)  
                    ->alignCenter()
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label('Activo')
                    ->toggleable(isToggledHiddenByDefault: true)  
                    ->alignCenter()
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label('Fecha de creación')
                    ->dateTime('M d, Y')
                    ->sortable()
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Fecha de actualización')
                    ->alignCenter()
                    ->date('d-m-Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                TrashedFilter::make(),
            ])
            ->recordActions([
                EditAction::make()
                    ->label('Editar'),
                DeleteAction::make()
                    ->label('Eliminar')
                    ->modalHeading(fn ($record) => '¿Quieres eliminar ' . $record->name . '?')
                    ->modalDescription('Esta acción no se puede deshacer')
                    ->modalButton('Sí, Eliminar')
                    ->icon('heroicon-o-trash'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ]);
    }
}
