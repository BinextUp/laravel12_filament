<?php

namespace App\Filament\Resources\Departaments\Pages;

use App\Filament\Resources\Departaments\DepartamentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDepartament extends CreateRecord
{
    protected static string $resource = DepartamentResource::class;
      public function getHeading():  string
    {
        return 'Nueva Departamento';
    }
    public function getTitle(): string
    {
        return 'Nueva Departamento';
    }
    public function getBreadcrumb(): string
    {
        return 'Nueva Departamento'; 
    }

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar Departamento');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }
}
