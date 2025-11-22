<?php

namespace App\Filament\Resources\Countries\Pages;

use App\Filament\Resources\Countries\CountryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCountry extends CreateRecord
{
    protected static string $resource = CountryResource::class;

    public function getHeading():  string
    {
        return 'Nuevo País';
    }
    public function getTitle(): string
    {
        return 'Nuevo País';
    }
    public function getBreadcrumb(): string
    {
        return 'Nuevo País'; 
    }
   
    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar País');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }

}
