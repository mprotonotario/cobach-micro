<?php

namespace App\Filament\Resources\Periods\Pages;

use App\Filament\Pages\GeneralSchedulePage;
use App\Filament\Resources\Periods\PeriodResource;
use App\Filament\Resources\PeriodSubjectAssignments\PeriodSubjectAssignmentResource;
use App\Models\Period;
use App\Services\ScheduleGeneratorService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditPeriod extends EditRecord
{
    protected static string $resource = PeriodResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('generate_schedule')
                ->label('Generar Horario Automáticamente')
                ->icon(Heroicon::OutlinedSparkles)
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Generar Horario Automáticamente')
                ->modalDescription('Se generarán los bloques del horario para todos los grupos de este periodo respetando los bloques globales y evitando empalmes de docentes.')
                ->action(function (ScheduleGeneratorService $generator): void {
                    /** @var Period $record */
                    $record = $this->getRecord();
                    $result = $generator->generate($record);

                    $body = "Horas asignadas: {$result['total_assigned_hours']} / {$result['total_required_hours']}.";
                    if (! empty($result['unplaced'])) {
                        $missing = collect($result['unplaced'])
                            ->map(fn (array $item): string => "{$item['group']} {$item['subject']} (-{$item['missing_hours']}h)")
                            ->implode(', ');
                        $body .= " Sin ubicar: {$missing}";
                    }

                    Notification::make()
                        ->title(empty($result['unplaced']) ? 'Horario generado correctamente' : 'Horario generado parcialmente')
                        ->body($body)
                        ->color(empty($result['unplaced']) ? 'success' : 'warning')
                        ->send();
                }),

            Action::make('manage_assignments')
                ->label('Carga Académica')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('info')
                ->url(fn (): string => PeriodSubjectAssignmentResource::getUrl()),

            Action::make('view_schedule')
                ->label('Ver Sábana de Horarios')
                ->icon(Heroicon::OutlinedTableCells)
                ->color('success')
                ->url(fn (): string => GeneralSchedulePage::getUrl(['periodId' => $this->getRecord()->id])),

            DeleteAction::make(),
        ];
    }
}
