<?php

namespace App\Filament\Widgets;

use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\ScheduleSlot;
use App\Models\Subject;
use App\Models\Teacher;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class TimetableStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 'full';

    protected int|array|null $columns = [
        'default' => 1,
        'sm' => 2,
        'xl' => 4,
    ];

    protected function getStats(): array
    {
        $period = Period::query()->where('is_active', true)->first()
            ?? Period::query()->latest('id')->first();

        if ($period === null) {
            return [
                Stat::make('Periodo Activo', 'Sin configurar')
                    ->description('Crea y activa un periodo escolar')
                    ->color('warning')
                    ->icon(Heroicon::OutlinedCalendarDays),
            ];
        }

        $activeGroups = $period->activeGroups();
        $allowedGrades = $period->allowedGrades();

        $requiredHours = (int) PeriodSubjectAssignment::query()
            ->where('period_id', $period->id)
            ->whereIn('grade', $allowedGrades)
            ->sum('weekly_hours');

        $assignedClassSlots = ScheduleSlot::query()
            ->where('period_id', $period->id)
            ->whereNotNull('period_subject_assignment_id')
            ->count();

        $globalSlots = ScheduleSlot::query()
            ->where('period_id', $period->id)
            ->whereNotNull('global_block_id')
            ->count();

        $coverage = $requiredHours > 0
            ? min(100, (int) round(($assignedClassSlots / $requiredHours) * 100))
            : 0;

        $dailyCounts = [];
        foreach (array_keys(ScheduleSlot::DAYS) as $day) {
            $dailyCounts[] = ScheduleSlot::query()
                ->where('period_id', $period->id)
                ->where('day_of_week', $day)
                ->whereNotNull('period_subject_assignment_id')
                ->count();
        }

        $activeTeachers = Teacher::query()->where('is_active', true)->get();
        $teacherLoads = $activeTeachers->map(fn (Teacher $t): int => $t->assignedHoursForPeriod($period->id));
        $avgLoad = $activeTeachers->isNotEmpty() ? round($teacherLoads->avg(), 1) : 0;
        $maxLoad = $teacherLoads->max() ?? 0;

        $subjectsCount = Subject::query()->count();
        $globalBlocksCount = $period->globalBlocks()->count();

        return [
            Stat::make('Periodo Escolar Activo', $period->name)
                ->description("Tipo {$period->type} · {$activeGroups->count()} grupos (" . $activeGroups->pluck('name')->implode(', ') . ')')
                ->descriptionIcon(Heroicon::OutlinedCalendarDays)
                ->color('primary'),

            Stat::make('Cobertura de Horario', "{$assignedClassSlots} / {$requiredHours} hrs")
                ->description("{$coverage}% programado · {$globalSlots} bloques globales")
                ->descriptionIcon($coverage === 100 ? Heroicon::OutlinedCheckCircle : Heroicon::OutlinedExclamationTriangle)
                ->chart($dailyCounts)
                ->color($coverage === 100 ? 'success' : ($coverage >= 80 ? 'warning' : 'danger')),

            Stat::make('Docentes Activos', (string) $activeTeachers->count())
                ->description("Promedio {$avgLoad} hrs/sem · Máx {$maxLoad} hrs")
                ->descriptionIcon(Heroicon::OutlinedAcademicCap)
                ->color('info'),

            Stat::make('Catálogo Académico', "{$subjectsCount} materias")
                ->description("{$globalBlocksCount} eventos globales institucionales")
                ->descriptionIcon(Heroicon::OutlinedBookOpen)
                ->color('warning'),
        ];
    }
}
