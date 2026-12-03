<?php

namespace App\Filament\Pages;

use App\Filament\Resources\PeriodSubjectAssignments\PeriodSubjectAssignmentResource;
use App\Models\GlobalBlock;
use App\Models\Group;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\ScheduleSlot;
use App\Models\Teacher;
use App\Services\ScheduleExportService;
use App\Services\ScheduleGeneratorService;
use BackedEnum;
use BezhanSalleh\FilamentShield\Traits\HasPageShield;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Url;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class GeneralSchedulePage extends Page
{
    use HasPageShield;

    protected string $view = 'filament.pages.general-schedule-page';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTableCells;

    protected static ?string $navigationLabel = 'Sábana de Horarios';

    protected static ?string $title = 'Horario General';

    protected static string|UnitEnum|null $navigationGroup = 'Horarios Escolares';

    protected static ?int $navigationSort = 6;

    #[Url]
    public ?int $periodId = null;

    #[Url]
    public string $viewMode = 'calendar';

    public string $calendarScope = 'group';

    public ?int $selectedGroupId = null;

    public ?int $selectedTeacherId = null;

    public int $selectedDay = 1;

    public ?int $highlightTeacherId = null;

    // Estado del modal de edición manual de celda
    public bool $showEditModal = false;

    public ?int $editGroupId = null;

    public ?int $editDay = null;

    public ?string $editTimeBlock = null;

    public ?int $editAssignmentId = null;

    public string $swapTarget = '';

    public ?string $editError = null;

    public function mount(): void
    {
        if ($this->periodId === null || ! Period::query()->whereKey($this->periodId)->exists()) {
            $this->periodId = Period::query()->where('is_active', true)->value('id')
                ?? Period::query()->latest('id')->value('id');
        }

        $this->syncDefaultSelections();
    }

    public function updatedPeriodId(): void
    {
        $this->selectedGroupId = null;
        $this->selectedTeacherId = null;
        $this->highlightTeacherId = null;
        unset($this->activePeriod, $this->matrixData, $this->periodTeachers, $this->calendarEvents);
        $this->syncDefaultSelections();
        $this->dispatchCalendarRefresh();
    }

    public function updatedViewMode(): void
    {
        if ($this->viewMode === 'calendar') {
            $this->dispatchCalendarRefresh();
        }
    }

    public function updatedCalendarScope(): void
    {
        $this->syncDefaultSelections();
        $this->dispatchCalendarRefresh();
    }

    public function updatedSelectedGroupId(): void
    {
        unset($this->calendarEvents);
        $this->dispatchCalendarRefresh();
    }

    public function updatedSelectedTeacherId(): void
    {
        unset($this->calendarEvents);
        $this->dispatchCalendarRefresh();
    }

    private function syncDefaultSelections(): void
    {
        $period = $this->activePeriod;
        if ($period === null) {
            return;
        }

        if ($this->selectedGroupId === null) {
            $this->selectedGroupId = $period->activeGroups()->first()?->id;
        }

        if ($this->selectedTeacherId === null) {
            $this->selectedTeacherId = $this->periodTeachers->first()?->id;
        }
    }

    private function dispatchCalendarRefresh(): void
    {
        $this->dispatch('calendar-events-updated', events: $this->calendarEvents, scope: $this->calendarScope);
    }

    #[Computed]
    public function periods(): Collection
    {
        return Period::query()
            ->orderByDesc('is_active')
            ->orderByDesc('id')
            ->get();
    }

    #[Computed]
    public function activePeriod(): ?Period
    {
        if (! $this->periodId) {
            return null;
        }

        return Period::query()->find($this->periodId);
    }

    #[Computed]
    public function matrixData(): array
    {
        $period = $this->activePeriod;
        if ($period === null) {
            return [];
        }

        return app(ScheduleExportService::class)->buildMatrixData($period);
    }

    #[Computed]
    public function periodTeachers(): Collection
    {
        $period = $this->activePeriod;
        if ($period === null) {
            return collect();
        }

        $teacherIds = PeriodSubjectAssignment::query()
            ->where('period_id', $period->id)
            ->distinct()
            ->pluck('teacher_id');

        return Teacher::query()
            ->whereIn('id', $teacherIds)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();
    }

    #[Computed]
    public function groupAssignments(): Collection
    {
        $group = $this->editGroup;
        if (! $this->periodId || $group === null) {
            return collect();
        }

        return PeriodSubjectAssignment::query()
            ->with(['subject', 'teacher'])
            ->where('period_id', $this->periodId)
            ->where('grade', $group->grade)
            ->get()
            ->sortBy(fn (PeriodSubjectAssignment $a): string => $a->subject->code);
    }

    #[Computed]
    public function editGroup(): ?Group
    {
        return $this->editGroupId ? Group::query()->find($this->editGroupId) : null;
    }

    /**
     * Eventos formateados para FullCalendar v6 (semana fija Lun-Vie 2026-12-07..2026-12-11).
     *
     * @return array<int, array<string, mixed>>
     */
    #[Computed]
    public function calendarEvents(): array
    {
        $period = $this->activePeriod;
        if ($period === null) {
            return [];
        }

        $dayDates = [
            1 => '2026-12-07',
            2 => '2026-12-08',
            3 => '2026-12-09',
            4 => '2026-12-10',
            5 => '2026-12-11',
        ];

        $events = [];

        // Bloques globales
        $globalBlocks = $period->globalBlocks()->get();
        foreach ($globalBlocks as $gb) {
            $date = $dayDates[$gb->day_of_week] ?? null;
            if (! $date) {
                continue;
            }
            [$start, $end] = ScheduleSlot::timeBlockToStartEnd($gb->time_block);
            $bg = $gb->color_hex ?: '#FFFF00';
            $fg = ScheduleExportService::isDarkHex($bg) ? '#FFFFFF' : '#111827';

            $events[] = [
                'id' => "gb-{$gb->id}",
                'title' => $gb->name,
                'start' => "{$date}T{$start}",
                'end' => "{$date}T{$end}",
                'backgroundColor' => $bg,
                'borderColor' => '#6b7280',
                'textColor' => $fg,
                'editable' => false,
                'extendedProps' => [
                    'isGlobal' => true,
                    'day' => $gb->day_of_week,
                    'timeBlock' => $gb->time_block,
                    'subtitle' => 'Bloque Institucional',
                ],
            ];
        }

        // Clases según alcance seleccionado (por Grupo o por Docente)
        $slotsQuery = ScheduleSlot::query()
            ->with(['group', 'assignment.subject', 'assignment.teacher'])
            ->where('period_id', $period->id)
            ->whereNotNull('period_subject_assignment_id');

        if ($this->calendarScope === 'teacher' && $this->selectedTeacherId) {
            $slotsQuery->whereHas('assignment', fn ($q) => $q->where('teacher_id', $this->selectedTeacherId));
        } elseif ($this->selectedGroupId) {
            $slotsQuery->where('group_id', $this->selectedGroupId);
        } else {
            return $events;
        }

        foreach ($slotsQuery->get() as $slot) {
            $assignment = $slot->assignment;
            $date = $dayDates[$slot->day_of_week] ?? null;
            if ($assignment === null || ! $date) {
                continue;
            }

            [$start, $end] = ScheduleSlot::timeBlockToStartEnd($slot->time_block);
            $bg = $assignment->subject->color_hex ?: '#FDE9D9';
            $fg = ScheduleExportService::isDarkHex($bg) ? '#FFFFFF' : '#111827';

            $subtitle = $this->calendarScope === 'teacher'
                ? "Grupo {$slot->group->name} • {$assignment->subject->name}"
                : $assignment->teacher->full_name;

            $events[] = [
                'id' => "slot-{$slot->id}",
                'title' => $this->calendarScope === 'teacher'
                    ? "{$assignment->subject->code} ({$slot->group->name})"
                    : $assignment->subject->code,
                'start' => "{$date}T{$start}",
                'end' => "{$date}T{$end}",
                'backgroundColor' => $bg,
                'borderColor' => '#9ca3af',
                'textColor' => $fg,
                'editable' => $this->calendarScope === 'group',
                'extendedProps' => [
                    'isGlobal' => false,
                    'groupId' => $slot->group_id,
                    'day' => $slot->day_of_week,
                    'timeBlock' => $slot->time_block,
                    'subtitle' => $subtitle,
                    'subjectName' => $assignment->subject->name,
                    'teacherName' => $assignment->teacher->full_name,
                    'groupName' => $slot->group->name,
                ],
            ];
        }

        return $events;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('manage_assignments')
                ->label('Carga Académica')
                ->icon(Heroicon::OutlinedClipboardDocumentList)
                ->color('info')
                ->url(fn (): string => PeriodSubjectAssignmentResource::getUrl()),

            Action::make('generate_schedule')
                ->label('Generar Horario Automáticamente')
                ->icon(Heroicon::OutlinedSparkles)
                ->color('primary')
                ->requiresConfirmation()
                ->modalHeading('Generar Horario Automáticamente')
                ->modalDescription('Se recalcularán todas las celdas del periodo seleccionado respetando los bloques globales y evitando cualquier empalme de docentes.')
                ->disabled(fn (): bool => $this->activePeriod === null)
                ->action(function (ScheduleGeneratorService $generator): void {
                    $period = $this->activePeriod;
                    if ($period === null) {
                        return;
                    }

                    $result = $generator->generate($period);

                    $body = "Horas colocadas: {$result['total_assigned_hours']} / {$result['total_required_hours']}. Bloques globales: {$result['global_slots_created']}.";
                    if (! empty($result['unplaced'])) {
                        $missing = collect($result['unplaced'])
                            ->map(fn (array $u): string => "{$u['group']} {$u['subject']} (-{$u['missing_hours']}h)")
                            ->implode(', ');
                        $body .= " Pendientes: {$missing}";
                    }

                    Notification::make()
                        ->title(empty($result['unplaced']) ? 'Horario generado exitosamente' : 'Horario generado con advertencias')
                        ->body($body)
                        ->color(empty($result['unplaced']) ? 'success' : 'warning')
                        ->send();

                    unset($this->matrixData, $this->calendarEvents);
                    $this->dispatchCalendarRefresh();
                }),

            Action::make('export_excel')
                ->label('Exportar a Excel')
                ->icon(Heroicon::OutlinedArrowDownTray)
                ->color('success')
                ->disabled(fn (): bool => $this->activePeriod === null)
                ->action(function (ScheduleExportService $exporter): ?BinaryFileResponse {
                    $period = $this->activePeriod;
                    if ($period === null) {
                        return null;
                    }

                    $path = $exporter->exportExcel($period);
                    $slug = Str::slug($period->name);

                    return response()->download($path, "horario-general-{$slug}.xlsx")->deleteFileAfterSend(true);
                }),

            Action::make('export_pdf')
                ->label('Exportar a PDF')
                ->icon(Heroicon::OutlinedDocumentArrowDown)
                ->color('gray')
                ->disabled(fn (): bool => $this->activePeriod === null)
                ->action(function (ScheduleExportService $exporter): ?StreamedResponse {
                    $period = $this->activePeriod;
                    if ($period === null) {
                        return null;
                    }

                    $pdf = $exporter->exportPdf($period);
                    $slug = Str::slug($period->name);

                    return response()->streamDownload(
                        fn () => print ($pdf->output()),
                        "horario-general-{$slug}.pdf"
                    );
                }),
        ];
    }

    /**
     * Procesa el arrastrar-y-soltar (drag & drop) desde FullCalendar validando reglas duras en tiempo real.
     */
    public function handleCalendarDrop(int $groupId, int $sourceDay, string $sourceTimeBlock, int $targetDay, string $targetTimeBlock): bool
    {
        $period = $this->activePeriod;
        $group = Group::query()->find($groupId);

        if ($period === null || $group === null) {
            return false;
        }

        $result = app(ScheduleGeneratorService::class)->moveOrSwapWithinGroup(
            $period,
            $group,
            $sourceDay,
            $sourceTimeBlock,
            $targetDay,
            $targetTimeBlock
        );

        if (! $result['ok']) {
            $title = str_contains($result['message'], 'ya no tiene horas disponibles')
                ? 'Asignatura sin horas disponibles'
                : 'Conflicto de horario detectado';

            Notification::make()
                ->title($title)
                ->body($result['message'])
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->warning()
                ->duration(8000)
                ->send();

            $this->dispatch('schedule-alert', type: 'warning', title: $title, message: $result['message']);
            $this->dispatchCalendarRefresh();

            return false;
        }

        unset($this->matrixData, $this->calendarEvents);
        $this->dispatchCalendarRefresh();

        Notification::make()
            ->title('Horario actualizado')
            ->body($result['message'])
            ->success()
            ->send();

        return true;
    }

    public function openCellEditor(int $groupId, int $day, string $timeBlock): void
    {
        $period = $this->activePeriod;
        if ($period === null) {
            return;
        }

        $slot = ScheduleSlot::query()
            ->where('period_id', $period->id)
            ->where('group_id', $groupId)
            ->where('day_of_week', $day)
            ->where('time_block', $timeBlock)
            ->first();

        if ($slot?->global_block_id !== null || GlobalBlock::query()
            ->where('period_id', $period->id)
            ->where('day_of_week', $day)
            ->get()
            ->contains(fn (GlobalBlock $gb): bool => $gb->time_block === $timeBlock)
        ) {
            Notification::make()
                ->title('Bloque global protegido')
                ->body('Este bloque pertenece a un evento institucional global y no puede modificarse aquí.')
                ->warning()
                ->send();

            return;
        }

        $this->editGroupId = $groupId;
        $this->editDay = $day;
        $this->editTimeBlock = $timeBlock;
        $this->editAssignmentId = $slot?->period_subject_assignment_id;
        $this->swapTarget = '';
        $this->editError = null;
        $this->showEditModal = true;

        unset($this->groupAssignments, $this->editGroup);
    }

    public function closeCellEditor(): void
    {
        $this->showEditModal = false;
        $this->editError = null;
        $this->swapTarget = '';
    }

    public function saveCellAssignment(): void
    {
        $period = $this->activePeriod;
        $group = $this->editGroup;

        if ($period === null || $group === null || $this->editDay === null || $this->editTimeBlock === null) {
            return;
        }

        $assignment = $this->editAssignmentId
            ? PeriodSubjectAssignment::query()->with(['subject', 'teacher'])->find($this->editAssignmentId)
            : null;

        $result = app(ScheduleGeneratorService::class)->assignManualSlot(
            $period,
            $group,
            $this->editDay,
            $this->editTimeBlock,
            $assignment
        );

        if (! $result['ok']) {
            $this->editError = $result['message'];
            $isNoHours = str_contains($result['message'], 'ya no tiene horas disponibles');
            $title = $isNoHours ? 'Asignatura sin horas disponibles' : 'Conflicto de horario detectado';

            $notification = Notification::make()
                ->title($title)
                ->body($result['message'])
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->duration(8000);

            $isNoHours ? $notification->warning() : $notification->danger();
            $notification->send();

            $this->dispatch('schedule-alert', type: $isNoHours ? 'warning' : 'danger', title: $title, message: $result['message']);

            return;
        }

        $this->showEditModal = false;
        $this->editError = null;
        unset($this->matrixData, $this->calendarEvents);
        $this->dispatchCalendarRefresh();

        Notification::make()
            ->title('Horario actualizado')
            ->body($result['message'])
            ->success()
            ->send();
    }

    public function executeCellSwap(): void
    {
        $period = $this->activePeriod;
        $group = $this->editGroup;

        if ($period === null || $group === null || $this->editDay === null || $this->editTimeBlock === null) {
            return;
        }

        if (! str_contains($this->swapTarget, '|')) {
            $this->editError = 'Selecciona un día y bloque destino para mover o intercambiar.';

            return;
        }

        [$targetDay, $targetTimeBlock] = explode('|', $this->swapTarget, 2);

        $result = app(ScheduleGeneratorService::class)->moveOrSwapWithinGroup(
            $period,
            $group,
            $this->editDay,
            $this->editTimeBlock,
            (int) $targetDay,
            $targetTimeBlock
        );

        if (! $result['ok']) {
            $this->editError = $result['message'];
            $isNoHours = str_contains($result['message'], 'ya no tiene horas disponibles');
            $title = $isNoHours ? 'Movimiento bloqueado: sin horas disponibles' : 'No se pudo mover / intercambiar';

            $notification = Notification::make()
                ->title($title)
                ->body($result['message'])
                ->icon(Heroicon::OutlinedExclamationTriangle)
                ->duration(8000);

            $isNoHours ? $notification->warning() : $notification->danger();
            $notification->send();

            $this->dispatch('schedule-alert', type: $isNoHours ? 'warning' : 'danger', title: $title, message: $result['message']);

            return;
        }

        $this->showEditModal = false;
        $this->editError = null;
        $this->swapTarget = '';
        unset($this->matrixData, $this->calendarEvents);
        $this->dispatchCalendarRefresh();

        Notification::make()
            ->title('Movimiento aplicado')
            ->body($result['message'])
            ->success()
            ->send();
    }
}
