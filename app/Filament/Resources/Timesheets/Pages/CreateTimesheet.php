<?php

namespace App\Filament\Resources\Timesheets\Pages;

use App\Filament\Resources\Timesheets\TimesheetResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTimesheet extends CreateRecord
{
    protected static string $resource = TimesheetResource::class;
      public function getHeading():  string
    {
        return 'Nueva Hoja de Tiempo';
    }
    public function getTitle(): string
    {
        return 'Nueva Hoja de Tiempo';
    }
    public function getBreadcrumb(): string
    {
        return 'Nueva Hoja de Tiempo'; 
    }

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar Hoja de Tiempo');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }
}
