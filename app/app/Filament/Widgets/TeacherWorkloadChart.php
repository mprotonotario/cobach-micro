<?php

namespace App\Filament\Widgets;

use App\Models\Period;
use App\Models\Teacher;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class TeacherWorkloadChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Carga Horaria por Docente';

    protected ?string $description = 'Horas semanales asignadas frente al límite máximo en el periodo activo';

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $periodId = Period::query()->where('is_active', true)->value('id')
            ?? Period::query()->latest('id')->value('id');

        $teachers = Teacher::query()
            ->where('is_active', true)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get()
            ->map(fn (Teacher $t): array => [
                'name' => $t->full_name,
                'assigned' => $t->assignedHoursForPeriod($periodId),
                'max' => $t->max_weekly_hours,
            ])
            ->sortByDesc('assigned')
            ->values();

        return [
            'datasets' => [
                [
                    'label' => 'Horas asignadas',
                    'data' => $teachers->pluck('assigned')->all(),
                    'backgroundColor' => $teachers->map(function (array $t): string {
                        if ($t['assigned'] > $t['max']) {
                            return '#ef4444';
                        }
                        if ($t['assigned'] >= ($t['max'] * 0.8)) {
                            return '#f59e0b';
                        }

                        return '#0ea5e9';
                    })->all(),
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Máximo semanal',
                    'data' => $teachers->pluck('max')->all(),
                    'backgroundColor' => 'rgba(148, 163, 184, 0.35)',
                    'borderColor' => 'rgba(100, 116, 139, 0.6)',
                    'borderWidth' => 1,
                    'borderRadius' => 6,
                ],
            ],
            'labels' => $teachers->pluck('name')->all(),
        ];
    }

    protected function getOptions(): array|RawJs|null
    {
        return [
            'indexAxis' => 'y',
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
            'scales' => [
                'x' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
