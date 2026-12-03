<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\GeneralSchedulePage;
use App\Filament\Resources\PeriodSubjectAssignments\PeriodSubjectAssignmentResource;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class PeriodLoadSummaryWidget extends TableWidget
{
    protected static ?int $sort = 6;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected static ?string $heading = 'Estado de Carga Académica (Periodo Activo)';

    public function table(Table $table): Table
    {
        $period = Period::query()->where('is_active', true)->first()
            ?? Period::query()->latest('id')->first();

        return $table
            ->query(
                PeriodSubjectAssignment::query()
                    ->with(['subject', 'teacher'])
                    ->when(
                        $period !== null,
                        fn ($q) => $q->where('period_id', $period->id)->whereIn('grade', $period->allowedGrades()),
                        fn ($q) => $q->whereRaw('1 = 0')
                    )
            )
            ->columns([
                TextColumn::make('grade')
                    ->label('Grado')
                    ->formatStateUsing(fn (int $state): string => "{$state}° Grado")
                    ->badge()
                    ->color('primary')
                    ->sortable(),

                ColorColumn::make('subject.color_hex')
                    ->label('Color'),

                TextColumn::make('subject.code')
                    ->label('Clave')
                    ->badge()
                    ->searchable()
                    ->sortable(),

                TextColumn::make('subject.name')
                    ->label('Asignatura')
                    ->searchable(),

                TextColumn::make('teacher.full_name')
                    ->label('Docente')
                    ->searchable(['first_name', 'last_name'])
                    ->sortable(),

                TextColumn::make('schedule_slots_count')
                    ->label('Cobertura')
                    ->counts('scheduleSlots')
                    ->formatStateUsing(fn (mixed $state, PeriodSubjectAssignment $record): string => "{$state} / {$record->weekly_hours} hrs")
                    ->badge()
                    ->color(fn (PeriodSubjectAssignment $record): string => (int) $record->schedule_slots_count === (int) $record->weekly_hours ? 'success' : 'danger'),
            ])
            ->headerActions([
                Action::make('open_carga')
                    ->label('Carga Académica')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->color('info')
                    ->url(fn (): string => PeriodSubjectAssignmentResource::getUrl()),

                Action::make('open_schedule')
                    ->label('Ver Sábana de Horarios')
                    ->icon(Heroicon::OutlinedTableCells)
                    ->color('primary')
                    ->url(fn (): string => GeneralSchedulePage::getUrl()),
            ])
            ->defaultSort('grade')
            ->paginated([5, 10, 25])
            ->defaultPaginationPageOption(5);
    }
}
