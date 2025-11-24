<?php

namespace App\Filament\Resources\Calendars\Pages;

use App\Filament\Resources\Calendars\CalendarResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditCalendar extends EditRecord
{
    protected static string $resource = CalendarResource::class;

      protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->label('Eliminar ' . $this->getRecord()->name)
                ->modalHeading('¿Quieres eliminar ' . $this->getRecord()->name . '?')
                ->modalDescription('Esta acción no se puede deshacer')
                ->modalButton('Sí, Eliminar'),
            ForceDeleteAction::make()
            ->label('Eliminar Definitivo'),
            RestoreAction::make()
            ->label('Restaurar'),
        ];
    }
    public function getHeading():  string
    {
        return 'Editar Calendario';
    }
    public function getTitle(): string
    {
        return 'Modificar Calendario';
    }

    public function getBreadcrumbs(): array
    {
        $resource = static::getResource();
        $record = $this->getRecord();
    
        $breadcrumbs[$resource::getUrl('index')] = $resource::getBreadcrumb();
        $breadcrumbs[] = $this->getBreadcrumb(); 
        return $breadcrumbs;
    }
   
    public function getBreadcrumb(): string
    {
        return 'Editar - '. $this->getRecord()->name; 
    }

    protected function getFormActions(): array
    {
        $actions = parent::getFormActions();

        $actions[0]->label('Actualizar Cambio');
    
        $actions[1]->label('Cancelar');
       
        return $actions;
    }
}
