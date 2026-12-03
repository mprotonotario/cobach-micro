<?php

namespace App\Filament\Resources\PeriodSubjectAssignments\Pages;

use App\Filament\Resources\PeriodSubjectAssignments\PeriodSubjectAssignmentResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPeriodSubjectAssignments extends ListRecords
{
    protected static string $resource = PeriodSubjectAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Asignar Docente y Horas'),
        ];
    }
}
