<?php

namespace App\Filament\Resources\Cities\Pages;

use App\Filament\Resources\Cities\CityResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCity extends CreateRecord
{
    protected static string $resource = CityResource::class;
     public function getHeading():  string
    {
        return 'Nueva Ciudad';
    }
    public function getTitle(): string
    {
        return 'Nueva Ciudad';
    }
    public function getBreadcrumb(): string
    {
        return 'Nueva Ciudad'; 
    }

     protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar Ciudad');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }
}
