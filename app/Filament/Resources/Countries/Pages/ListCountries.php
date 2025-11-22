<?php

namespace App\Filament\Resources\Countries\Pages;

use App\Filament\Resources\Countries\CountryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCountries extends ListRecords
{
    protected static string $resource = CountryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nuevo País')
                ->color('success')
                ->icon('heroicon-o-plus'),            
        ];
    }
    public function getBreadcrumb(): ?string
    {
        return 'Listado de Paises'; 
    }
}
