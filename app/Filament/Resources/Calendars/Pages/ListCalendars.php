<?php

namespace App\Filament\Resources\Calendars\Pages;

use App\Filament\Resources\Calendars\CalendarResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCalendars extends ListRecords
{
    protected static string $resource = CalendarResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nuevo Calendario')
                ->color('success')
                ->icon('heroicon-o-plus'),            
        ];
    }
    public function getBreadcrumb(): ?string
    {
        return 'Listado de Calendarios'; 
    }
}
