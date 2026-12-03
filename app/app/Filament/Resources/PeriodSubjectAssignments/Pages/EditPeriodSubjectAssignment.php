<?php

namespace App\Filament\Resources\PeriodSubjectAssignments\Pages;

use App\Filament\Resources\PeriodSubjectAssignments\PeriodSubjectAssignmentResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPeriodSubjectAssignment extends EditRecord
{
    protected static string $resource = PeriodSubjectAssignmentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
