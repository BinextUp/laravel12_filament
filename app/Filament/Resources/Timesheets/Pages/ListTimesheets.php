<?php

namespace App\Filament\Resources\Timesheets\Pages;

use App\Filament\Resources\Timesheets\TimesheetResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListTimesheets extends ListRecords
{
    protected static string $resource = TimesheetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Nueva Hoja de Tiempo')
                ->color('success')
                ->icon('heroicon-o-plus'),            
        ];
    }
    public function getBreadcrumb(): ?string
    {
        return 'Listado de Hojas de Tiempo'; 
    }
}
