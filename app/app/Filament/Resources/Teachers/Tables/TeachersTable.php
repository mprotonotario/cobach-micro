<?php

namespace App\Filament\Resources\Teachers\Tables;

use App\Models\Period;
use App\Models\Teacher;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class TeachersTable
{
    public static function configure(Table $table): Table
    {
        $activePeriodId = Period::query()->where('is_active', true)->value('id');

        return $table
            ->columns([
                TextColumn::make('full_name')
                    ->label('Docente')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(['last_name', 'first_name']),

                TextColumn::make('email')
                    ->label('Correo')
                    ->searchable()
                    ->placeholder('Sin correo')
                    ->toggleable(),

                TextColumn::make('active_hours')
                    ->label('Carga horaria (Periodo activo)')
                    ->state(function (Teacher $record) use ($activePeriodId): string {
                        $assigned = $record->assignedHoursForPeriod($activePeriodId);

                        return "{$assigned} / {$record->max_weekly_hours} hrs";
                    })
                    ->badge()
                    ->color(function (Teacher $record) use ($activePeriodId): string {
                        $assigned = $record->assignedHoursForPeriod($activePeriodId);
                        if ($assigned > $record->max_weekly_hours) {
                            return 'danger';
                        }

                        return $assigned > 0 ? 'success' : 'gray';
                    }),

                TextColumn::make('active_subjects')
                    ->label('Materias impartidas')
                    ->state(function (Teacher $record) use ($activePeriodId): array {
                        if (! $activePeriodId) {
                            return [];
                        }

                        return $record->subjectAssignments()
                            ->with('subject')
                            ->where('period_id', $activePeriodId)
                            ->get()
                            ->pluck('subject.code')
                            ->filter()
                            ->unique()
                            ->values()
                            ->all();
                    })
                    ->badge()
                    ->color('info')
                    ->placeholder('Sin asignaciones'),

                IconColumn::make('is_active')
                    ->label('Activo')
                    ->boolean()
                    ->sortable(),
            ])
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Estado')
                    ->trueLabel('Solo activos')
                    ->falseLabel('Solo inactivos'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
