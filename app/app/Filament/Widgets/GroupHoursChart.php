<?php

namespace App\Filament\Widgets;

use App\Models\Group;
use App\Models\Period;
use App\Models\ScheduleSlot;
use Filament\Support\RawJs;
use Filament\Widgets\ChartWidget;

class GroupHoursChart extends ChartWidget
{
    protected static ?int $sort = 4;

    protected static ?bool $isLazyLoaded = false;

    protected int|string|array $columnSpan = 1;

    protected ?string $heading = 'Ocupación Semanal por Grupo';

    protected ?string $description = 'Capacidad de bloques horarios (40 disponibles por grupo)';

    protected ?string $maxHeight = '280px';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $period = Period::query()->where('is_active', true)->first()
            ?? Period::query()->latest('id')->first();

        if ($period === null) {
            return ['datasets' => [], 'labels' => []];
        }

        $groups = $period->activeGroups();
        $totalPerGroup = count(ScheduleSlot::DAYS) * count(ScheduleSlot::TIME_BLOCKS);

        $labels = [];
        $classCounts = [];
        $globalCounts = [];
        $freeCounts = [];

        foreach ($groups as $group) {
            /** @var Group $group */
            $labels[] = $group->name;

            $classCount = ScheduleSlot::query()
                ->where('period_id', $period->id)
                ->where('group_id', $group->id)
                ->whereNotNull('period_subject_assignment_id')
                ->count();

            $globalCount = ScheduleSlot::query()
                ->where('period_id', $period->id)
                ->where('group_id', $group->id)
                ->whereNotNull('global_block_id')
                ->count();

            $classCounts[] = $classCount;
            $globalCounts[] = $globalCount;
            $freeCounts[] = max(0, $totalPerGroup - $classCount - $globalCount);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Clases',
                    'data' => $classCounts,
                    'backgroundColor' => '#10b981',
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'Bloques globales',
                    'data' => $globalCounts,
                    'backgroundColor' => '#eab308',
                    'borderRadius' => 4,
                ],
                [
                    'label' => 'Horas libres',
                    'data' => $freeCounts,
                    'backgroundColor' => '#cbd5e1',
                    'borderRadius' => 4,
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
                    'max' => 40,
                    'ticks' => ['precision' => 0],
                ],
            ],
        ];
    }
}
