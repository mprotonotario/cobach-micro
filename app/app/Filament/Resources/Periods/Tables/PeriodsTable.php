<?php

namespace App\Filament\Resources\Periods\Tables;

use App\Filament\Pages\GeneralSchedulePage;
use App\Models\Period;
use App\Services\ScheduleGeneratorService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PeriodsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Periodo')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'A' ? 'info' : 'warning')
                    ->formatStateUsing(fn (string $state): string => $state === 'A' ? 'A (1°, 3°, 5°)' : 'B (2°, 4°, 6°)'),

                TextColumn::make('active_groups')
                    ->label('Grupos habilitados')
                    ->state(fn (Period $record): array => $record->activeGroups()->pluck('name')->all())
                    ->badge()
                    ->color('gray'),

                TextColumn::make('global_blocks_count')
                    ->label('Bloques globales')
                    ->counts('globalBlocks')
                    ->badge()
                    ->color('warning'),

                TextColumn::make('subject_assignments_count')
                    ->label('Cargas académicas')
                    ->counts('subjectAssignments')
                    ->badge()
                    ->color('info'),

                IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'A' => 'Periodo A (1, 3, 5)',
                        'B' => 'Periodo B (2, 4, 6)',
                    ]),
            ])
            ->recordActions([
                Action::make('activate')
                    ->label('Activar')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->hidden(fn (Period $record): bool => $record->is_active)
                    ->action(function (Period $record): void {
                        $record->update(['is_active' => true]);

                        $groups = $record->activeGroups()->pluck('name')->implode(', ');

                        Notification::make()
                            ->title("Periodo {$record->name} activado")
                            ->body("Grupos habilitados (Tipo {$record->type}): {$groups}")
                            ->success()
                            ->send();
                    }),

                Action::make('generate_schedule')
                    ->label('Generar horario')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->color('primary')
                    ->requiresConfirmation()
                    ->modalHeading('Generar Horario Automáticamente')
                    ->modalDescription('Se recalcularán todas las celdas del horario para este periodo respetando bloques globales y evitando empalmes docentes.')
                    ->action(function (Period $record, ScheduleGeneratorService $generator): void {
                        $result = $generator->generate($record);

                        $body = "Horas colocadas: {$result['total_assigned_hours']} / {$result['total_required_hours']}. Bloques globales reservados: {$result['global_slots_created']}.";
                        if (! empty($result['unplaced'])) {
                            $missing = collect($result['unplaced'])
                                ->map(fn (array $item): string => "{$item['group']} {$item['subject']} (-{$item['missing_hours']}h)")
                                ->implode(', ');
                            $body .= " Pendientes: {$missing}";
                        }

                        Notification::make()
                            ->title(empty($result['unplaced']) ? 'Horario generado sin conflictos' : 'Horario generado con horas pendientes')
                            ->body($body)
                            ->color(empty($result['unplaced']) ? 'success' : 'warning')
                            ->send();
                    }),

                Action::make('view_sheet')
                    ->label('Sábana')
                    ->icon(Heroicon::OutlinedTableCells)
                    ->color('gray')
                    ->url(fn (Period $record): string => GeneralSchedulePage::getUrl(['periodId' => $record->id])),

                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('id', 'desc');
    }
}
