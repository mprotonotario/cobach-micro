<?php

namespace App\Filament\Widgets;

use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class GradeHoursChart extends ChartWidget
{
    protected static ?int $sort = 5;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Distribución de Carga por Grado';

    protected ?string $description = 'Porcentaje de horas semanales requeridas según el grado';

    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getData(): array
    {
        $period = Period::query()->where('is_active', true)->first()
            ?? Period::query()->latest('id')->first();

        if ($period === null) {
            return ['datasets' => [], 'labels' => []];
        }

        $allowedGrades = $period->allowedGrades();
        $labels = [];
        $data = [];
        $colors = ['#f59e0b', '#0ea5e9', '#10b981', '#8b5cf6', '#ec4899', '#64748b'];

        foreach ($allowedGrades as $grade) {
            $hours = (int) PeriodSubjectAssignment::query()
                ->where('period_id', $period->id)
                ->where('grade', $grade)
                ->sum('weekly_hours');

            $labels[] = "{$grade}° Grado ({$hours} hrs)";
            $data[] = $hours;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Horas semanales',
                    'data' => $data,
                    'backgroundColor' => array_slice($colors, 0, count($data)),
                    'borderWidth' => 2,
                    'borderColor' => '#ffffff',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array|RawJs|null
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => true,
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
