<?php

namespace App\Filament\Resources\States\Pages;

use App\Filament\Resources\States\StateResource;
use Filament\Resources\Pages\CreateRecord;

class CreateState extends CreateRecord
{
    protected static string $resource = StateResource::class;

    public function getHeading():  string
    {
        return 'Nuevo Estado';
    }
    public function getTitle(): string
    {
        return 'Nuevo Estado';
    }
    public function getBreadcrumb(): string
    {
        return 'Nuevo Estado'; 
    }

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar Estado');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }
}
