<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Resources\Pages\CreateRecord;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    public function getHeading():  string
    {
        return 'Nuevo Empleado';
    }
    public function getTitle(): string
    {
        return 'Nuevo Empleado';
    }
    public function getBreadcrumb(): string
    {
        return 'Nuevo Empleado'; 
    }
   
    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar Empleado');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }

}
