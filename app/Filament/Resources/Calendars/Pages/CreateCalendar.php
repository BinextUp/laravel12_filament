<?php

namespace App\Filament\Resources\Calendars\Pages;

use App\Filament\Resources\Calendars\CalendarResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCalendar extends CreateRecord
{
    protected static string $resource = CalendarResource::class;
      public function getHeading():  string
    {
        return 'Nuevo Calendario';
    }
    public function getTitle(): string
    {
        return 'Nuevo Calendario';
    }
    public function getBreadcrumb(): string
    {
        return 'Nuevo Calendario'; 
    }

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Guardar Calendario');
        if (isset($actions[1])) {
            $actions[1]->label('Guardar y Nuevo');
        }
        $actions[2]->label('Cancelar');

        return $actions;
    }
}
