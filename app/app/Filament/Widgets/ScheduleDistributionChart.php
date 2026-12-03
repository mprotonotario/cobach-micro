<?php

namespace App\Filament\Widgets;

use App\Models\Period;
use App\Models\ScheduleSlot;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class ScheduleDistributionChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Distribución de Bloques por Día';

    protected ?string $description = 'Equilibrio semanal entre horas de clase y bloques globales institucionales';

    protected ?string $maxHeight = '300px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $periodId = Period::query()->where('is_active', true)->value('id')
            ?? Period::query()->latest('id')->value('id');

        $labels = [];
        $classHours = [];
        $globalHours = [];

        foreach (ScheduleSlot::DAYS as $dayNum => $dayName) {
            $labels[] = ucfirst(mb_strtolower($dayName));

            if (! $periodId) {
                $classHours[] = 0;
                $globalHours[] = 0;
                continue;
            }

            $classHours[] = ScheduleSlot::query()
                ->where('period_id', $periodId)
                ->where('day_of_week', $dayNum)
                ->whereNotNull('period_subject_assignment_id')
                ->count();

            $globalHours[] = ScheduleSlot::query()
                ->where('period_id', $periodId)
                ->where('day_of_week', $dayNum)
                ->whereNotNull('global_block_id')
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Horas de clase',
                    'data' => $classHours,
                    'backgroundColor' => '#f59e0b',
                    'borderRadius' => 6,
                ],
                [
                    'label' => 'Bloques globales',
                    'data' => $globalHours,
                    'backgroundColor' => '#6366f1',
                    'borderRadius' => 6,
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
            'scales' => [
                'x' => ['stacked' => true],
                'y' => [
                    'stacked' => true,
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
