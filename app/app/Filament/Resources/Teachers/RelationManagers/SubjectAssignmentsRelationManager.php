<?php

namespace App\Filament\Resources\Teachers\RelationManagers;

use App\Filament\Resources\PeriodSubjectAssignments\PeriodSubjectAssignmentResource;
use App\Models\PeriodSubjectAssignment;
use Filament\Actions\Action;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SubjectAssignmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'subjectAssignments';

    protected static ?string $title = 'Resumen de Carga Académica Asignada (Solo lectura)';

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('period.name')
                    ->label('Periodo')
                    ->sortable(),

                TextColumn::make('grade')
                    ->label('Grado')
                    ->formatStateUsing(fn (int $state): string => "{$state}° Grado")
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                TextColumn::make('groups_list')
                    ->label('Grupos')
                    ->state(fn (PeriodSubjectAssignment $record): array => $record->activeGroups()->pluck('name')->all())
                    ->badge()
                    ->color('info'),

                ColorColumn::make('subject.color_hex')
                    ->label('Color'),

                TextColumn::make('subject.code')
                    ->label('Clave')
                    ->badge()
                    ->sortable(),

                TextColumn::make('subject.name')
                    ->label('Asignatura')
                    ->searchable(),

                TextColumn::make('weekly_hours')
                    ->label('Horas totales')
                    ->badge()
                    ->color('success')
                    ->suffix(' hrs')
                    ->sortable(),
            ])
            ->headerActions([
                Action::make('manage_in_carga')
                    ->label('Configurar en Carga Académica')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->color('primary')
                    ->url(fn (): string => PeriodSubjectAssignmentResource::getUrl()),
            ])
            ->defaultSort('grade');
    }
}
