<?php

namespace App\Filament\Resources\PeriodSubjectAssignments\Tables;

use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\Teacher;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PeriodSubjectAssignmentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('period.name')
                    ->label('Periodo')
                    ->badge()
                    ->color('gray')
                    ->sortable(),

                TextColumn::make('grade')
                    ->label('Grado')
                    ->formatStateUsing(fn (int $state): string => "{$state}° Grado")
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('groups_list')
                    ->label('Grupos del grado')
                    ->state(fn (PeriodSubjectAssignment $record): array => $record->activeGroups()->pluck('name')->all())
                    ->badge()
                    ->color('info'),

                ColorColumn::make('subject.color_hex')
                    ->label('Color'),

                TextColumn::make('subject.code')
                    ->label('Clave')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject.name')
                    ->label('Asignatura')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('teacher.full_name')
                    ->label('Docente')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),

                TextColumn::make('weekly_hours')
                    ->label('Horas totales')
                    ->badge()
                    ->color('success')
                    ->suffix(' hrs')
                    ->sortable(),

                TextColumn::make('schedule_slots_count')
                    ->label('En sábana')
                    ->counts('scheduleSlots')
                    ->formatStateUsing(function (mixed $state, PeriodSubjectAssignment $record): string {
                        $required = $record->totalRequiredHours();

                        return "{$state} / {$required}";
                    })
                    ->badge()
                    ->color(fn (PeriodSubjectAssignment $record): string => (int) $record->schedule_slots_count === $record->totalRequiredHours() ? 'success' : 'warning'),
            ])
            ->filters([
                SelectFilter::make('period_id')
                    ->label('Periodo')
                    ->options(fn (): array => Period::query()->orderByDesc('is_active')->pluck('name', 'id')->all())
                    ->default(fn () => Period::query()->where('is_active', true)->value('id')),

                SelectFilter::make('grade')
                    ->label('Grado')
                    ->options([
                        1 => '1° Grado',
                        2 => '2° Grado',
                        3 => '3° Grado',
                        4 => '4° Grado',
                        5 => '5° Grado',
                        6 => '6° Grado',
                    ]),

                SelectFilter::make('teacher_id')
                    ->label('Docente')
                    ->options(fn (): array => Teacher::query()
                        ->orderBy('last_name')
                        ->orderBy('first_name')
                        ->get()
                        ->pluck('full_name', 'id')
                        ->all()),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('grade');
    }
}
