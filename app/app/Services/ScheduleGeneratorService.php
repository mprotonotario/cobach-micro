<?php

namespace App\Services;

use App\Models\GlobalBlock;
use App\Models\Group;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\ScheduleSlot;
use Illuminate\Support\Facades\DB;

class ScheduleGeneratorService
{
    /**
     * Genera automáticamente el horario completo para un periodo escolar.
     * Cada asignación por grado se distribuye en todos los grupos activos de ese grado,
     * respetando bloques globales, cero empalmes docentes, horas exactas y correlatividad diaria.
     *
     * @return array{
     *     total_required_hours: int,
     *     total_assigned_hours: int,
     *     global_slots_created: int,
     *     unplaced: array<int, array{group: string, subject: string, teacher: string, missing_hours: int}>,
     *     warnings: array<int, string>
     * }
     */
    public function generate(Period $period, bool $randomize = true): array
    {
        $groups = $period->activeGroups();
        $groupIds = $groups->pluck('id')->all();
        $allowedGrades = $period->allowedGrades();
        $days = array_keys(ScheduleSlot::DAYS);
        $blocks = ScheduleSlot::TIME_BLOCKS;

        $globalBlocks = $period->globalBlocks()->get();

        $assignments = $period->subjectAssignments()
            ->with(['subject', 'teacher'])
            ->whereIn('grade', $allowedGrades)
            ->where('weekly_hours', '>', 0)
            ->get();

        $warnings = [];
        if ($groups->isEmpty()) {
            $warnings[] = "No hay grupos activos registrados para el periodo tipo {$period->type}.";
        }
        if ($assignments->isEmpty()) {
            $warnings[] = 'No hay asignaciones de carga académica configuradas para este periodo.';
        }

        // Expandir asignaciones de grado -> repartir sus horas totales entre los grupos activos de ese grado
        $tasks = [];
        foreach ($assignments as $assignment) {
            $matchingGroups = $groups->where('grade', $assignment->grade)->values();
            if ($matchingGroups->isEmpty()) {
                $warnings[] = "No hay grupos activos para {$assignment->grade}° grado ({$assignment->subject->code}).";
                continue;
            }

            $hoursDistribution = $assignment->hoursPerGroup($matchingGroups);

            foreach ($matchingGroups as $group) {
                $groupHours = $hoursDistribution[$group->id] ?? 0;
                if ($groupHours <= 0) {
                    continue;
                }

                $tasks[] = [
                    'task_key' => "{$assignment->id}:{$group->id}",
                    'assignment_id' => $assignment->id,
                    'group_id' => $group->id,
                    'group_name' => $group->name,
                    'subject_id' => $assignment->subject_id,
                    'subject_code' => $assignment->subject->code,
                    'teacher_id' => $assignment->teacher_id,
                    'teacher_name' => $assignment->teacher->full_name,
                    'weekly_hours' => $groupHours,
                ];
            }
        }

        $previousSignature = $this->currentScheduleSignature($period);

        $teacherTotalHours = [];
        foreach ($tasks as $t) {
            $teacherTotalHours[$t['teacher_id']] = ($teacherTotalHours[$t['teacher_id']] ?? 0) + $t['weekly_hours'];
        }

        $baseGrid = [];
        $globalSlotsCount = 0;
        $blockIndexMap = array_flip($blocks);

        foreach ($groupIds as $gid) {
            foreach ($days as $day) {
                foreach ($blocks as $bIdx => $_) {
                    $baseGrid[$gid][$day][$bIdx] = null;
                }
            }
        }

        foreach ($globalBlocks as $gb) {
            $tb = $gb->time_block;
            if (! isset($blockIndexMap[$tb]) || ! in_array($gb->day_of_week, $days, true)) {
                continue;
            }
            $bIdx = $blockIndexMap[$tb];
            foreach ($groupIds as $gid) {
                $baseGrid[$gid][$gb->day_of_week][$bIdx] = [
                    'type' => 'global',
                    'global_block_id' => $gb->id,
                ];
                $globalSlotsCount++;
            }
        }

        foreach ($groups as $group) {
            $availableGroupSlots = 0;
            foreach ($days as $day) {
                foreach ($blocks as $bIdx => $_) {
                    if ($baseGrid[$group->id][$day][$bIdx] === null) {
                        $availableGroupSlots++;
                    }
                }
            }
            $groupRequired = array_sum(array_map(
                fn (array $t): int => $t['group_id'] === $group->id ? $t['weekly_hours'] : 0,
                $tasks
            ));
            if ($groupRequired > $availableGroupSlots) {
                $warnings[] = "El grupo {$group->name} requiere {$groupRequired} h, pero solo tiene {$availableGroupSlots} bloques disponibles tras descontar bloques globales.";
            }
        }

        $totalRequired = array_sum(array_column($tasks, 'weekly_hours'));
        $attempts = ($randomize && ! empty($tasks)) ? 8 : 1;

        $bestCandidate = null;

        for ($attempt = 0; $attempt < $attempts; $attempt++) {
            $candidate = $this->runSingleGenerationAttempt(
                $tasks,
                $teacherTotalHours,
                $baseGrid,
                $groupIds,
                $days,
                $blocks,
                $randomize
            );

            $candidate['signature'] = $this->gridSignature($candidate['grid'], $groupIds, $days, $blocks);

            if ($bestCandidate === null) {
                $bestCandidate = $candidate;
            } else {
                $bestMatchesPrev = $previousSignature !== '' && $bestCandidate['signature'] === $previousSignature;
                $candMatchesPrev = $previousSignature !== '' && $candidate['signature'] === $previousSignature;

                if ($candidate['total_assigned'] > $bestCandidate['total_assigned']) {
                    $bestCandidate = $candidate;
                } elseif ($candidate['total_assigned'] === $bestCandidate['total_assigned']) {
                    if ($bestMatchesPrev && ! $candMatchesPrev) {
                        $bestCandidate = $candidate;
                    } elseif ($bestMatchesPrev === $candMatchesPrev && $candidate['soft_penalty'] < $bestCandidate['soft_penalty']) {
                        $bestCandidate = $candidate;
                    }
                }
            }

            if (
                $bestCandidate['total_assigned'] === $totalRequired
                && $bestCandidate['soft_penalty'] === 0
                && ($previousSignature === '' || $bestCandidate['signature'] !== $previousSignature)
                && $attempt >= 1
            ) {
                break;
            }
        }

        $finalGrid = $bestCandidate['grid'];
        $placedByTask = $bestCandidate['placed_by_task'];
        $sortedTasks = $bestCandidate['sorted_tasks'];

        DB::transaction(function () use ($period, $groupIds, $days, $blocks, $finalGrid): void {
            ScheduleSlot::query()->where('period_id', $period->id)->delete();

            $now = now();
            $rows = [];

            foreach ($groupIds as $gid) {
                foreach ($days as $day) {
                    foreach ($blocks as $bIdx => $timeBlock) {
                        $cell = $finalGrid[$gid][$day][$bIdx] ?? null;
                        if ($cell === null) {
                            continue;
                        }

                        $rows[] = [
                            'period_id' => $period->id,
                            'group_id' => $gid,
                            'day_of_week' => $day,
                            'time_block' => $timeBlock,
                            'period_subject_assignment_id' => $cell['type'] === 'class' ? $cell['assignment_id'] : null,
                            'global_block_id' => $cell['type'] === 'global' ? $cell['global_block_id'] : null,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }
            }

            foreach (array_chunk($rows, 250) as $chunk) {
                ScheduleSlot::query()->insert($chunk);
            }
        });

        $totalAssigned = (int) $bestCandidate['total_assigned'];
        $unplaced = [];

        foreach ($sortedTasks as $task) {
            $missing = $task['weekly_hours'] - ($placedByTask[$task['task_key']] ?? 0);
            if ($missing > 0) {
                $unplaced[] = [
                    'group' => $task['group_name'],
                    'subject' => $task['subject_code'],
                    'teacher' => $task['teacher_name'],
                    'missing_hours' => $missing,
                ];
            }
        }

        return [
            'total_required_hours' => $totalRequired,
            'total_assigned_hours' => $totalAssigned,
            'global_slots_created' => $globalSlotsCount,
            'unplaced' => $unplaced,
            'warnings' => $warnings,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     * @return array{
     *     grid: array,
     *     placed_by_task: array<string, int>,
     *     sorted_tasks: array<int, array<string, mixed>>,
     *     total_assigned: int,
     *     soft_penalty: int
     * }
     */
    private function runSingleGenerationAttempt(
        array $tasks,
        array $teacherTotalHours,
        array $grid,
        array $groupIds,
        array $days,
        array $blocks,
        bool $randomize
    ): array {
        $teacherBusy = [];

        $tieBreaker = [];
        foreach ($tasks as $idx => $t) {
            $tieBreaker[$t['task_key']] = $randomize ? random_int(0, 100000) : $idx;
        }

        $sortedTasks = $tasks;
        usort($sortedTasks, function (array $a, array $b) use ($teacherTotalHours, $tieBreaker, $randomize): int {
            $aLoad = ($teacherTotalHours[$a['teacher_id']] ?? 0) + ($randomize ? ($tieBreaker[$a['task_key']] % 3) : 0);
            $bLoad = ($teacherTotalHours[$b['teacher_id']] ?? 0) + ($randomize ? ($tieBreaker[$b['task_key']] % 3) : 0);

            $tCmp = $bLoad <=> $aLoad;
            if ($tCmp !== 0) {
                return $tCmp;
            }
            $hCmp = $b['weekly_hours'] <=> $a['weekly_hours'];
            if ($hCmp !== 0) {
                return $hCmp;
            }

            return $tieBreaker[$a['task_key']] <=> $tieBreaker[$b['task_key']];
        });

        $placedByTask = [];
        $taskMap = [];
        $maxHours = 0;
        foreach ($sortedTasks as $t) {
            $placedByTask[$t['task_key']] = 0;
            $taskMap[$t['task_key']] = $t;
            if ($t['weekly_hours'] > $maxHours) {
                $maxHours = $t['weekly_hours'];
            }
        }

        $candidateDays = $days;
        if ($randomize) {
            shuffle($candidateDays);
        }

        for ($round = 0; $round < $maxHours; $round++) {
            $roundTasks = $sortedTasks;
            if ($randomize && $round > 0) {
                shuffle($roundTasks);
            }

            foreach ($roundTasks as $task) {
                if ($placedByTask[$task['task_key']] >= $task['weekly_hours']) {
                    continue;
                }

                if ($randomize) {
                    shuffle($candidateDays);
                }

                $best = $this->findBestSlotForTask($task, $grid, $teacherBusy, $candidateDays, $blocks, $randomize);
                if ($best !== null) {
                    [$day, $bIdx] = $best;
                    $this->placeInGrid($task, $day, $bIdx, $grid, $teacherBusy);
                    $placedByTask[$task['task_key']]++;
                }
            }
        }

        foreach ($sortedTasks as $task) {
            while ($placedByTask[$task['task_key']] < $task['weekly_hours']) {
                $repaired = $this->repairPlaceTask($task, $taskMap, $grid, $teacherBusy, $candidateDays, $blocks, $randomize);
                if (! $repaired) {
                    break;
                }
                $placedByTask[$task['task_key']]++;
            }
        }

        $this->compactGroupSchedules($groupIds, $taskMap, $grid, $teacherBusy, $days, $blocks);

        return [
            'grid' => $grid,
            'placed_by_task' => $placedByTask,
            'sorted_tasks' => $sortedTasks,
            'total_assigned' => array_sum($placedByTask),
            'soft_penalty' => $this->evaluateGridSoftPenalty($grid, $groupIds, $days, $blocks),
        ];
    }

    /**
     * Valida si se puede colocar (o dejar vacío) un slot manual sin violar bloques globales,
     * grado correspondiente, límite de horas, empalmes docentes ni horas intercaladas.
     *
     * @param  int|array<int, int>|null  $ignoreSlotIds
     * @return array{ok: bool, message: string|null}
     */
    public function validateSlotAssignment(
        Period $period,
        Group $group,
        int $dayOfWeek,
        string $timeBlock,
        ?PeriodSubjectAssignment $assignment,
        int|array|null $ignoreSlotIds = null
    ): array {
        $ignoreIds = match (true) {
            is_array($ignoreSlotIds) => array_values(array_filter($ignoreSlotIds)),
            $ignoreSlotIds !== null => [$ignoreSlotIds],
            default => [],
        };

        $dayName = ScheduleSlot::DAYS[$dayOfWeek] ?? (string) $dayOfWeek;

        $globalBlock = GlobalBlock::query()
            ->where('period_id', $period->id)
            ->where('day_of_week', $dayOfWeek)
            ->get()
            ->first(fn (GlobalBlock $gb): bool => $gb->time_block === $timeBlock);

        if ($globalBlock !== null) {
            return [
                'ok' => false,
                'message' => "El bloque {$dayName} {$timeBlock} está reservado por el bloque global \"{$globalBlock->name}\".",
            ];
        }

        if ($assignment === null) {
            return ['ok' => true, 'message' => null];
        }

        if ((int) $assignment->grade !== (int) $group->grade) {
            return [
                'ok' => false,
                'message' => "La asignatura {$assignment->subject->code} corresponde a {$assignment->grade}° grado, no al grupo {$group->name}.",
            ];
        }

        // Validación de límite total de horas de la asignatura en el periodo/grado
        $totalPlacedElsewhere = ScheduleSlot::query()
            ->where('period_id', $period->id)
            ->where('period_subject_assignment_id', $assignment->id)
            ->when(! empty($ignoreIds), fn ($q) => $q->whereNotIn('id', $ignoreIds))
            ->count();

        if ($totalPlacedElsewhere >= (int) $assignment->weekly_hours) {
            return [
                'ok' => false,
                'message' => "La asignatura {$assignment->subject->code} ya no tiene horas disponibles ({$totalPlacedElsewhere} de {$assignment->weekly_hours} horas semanales asignadas).",
            ];
        }

        $conflictSlot = ScheduleSlot::query()
            ->with(['group', 'assignment.subject', 'assignment.teacher'])
            ->where('period_id', $period->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('time_block', $timeBlock)
            ->where('group_id', '!=', $group->id)
            ->when(! empty($ignoreIds), fn ($q) => $q->whereNotIn('id', $ignoreIds))
            ->whereHas('assignment', fn ($q) => $q->where('teacher_id', $assignment->teacher_id))
            ->first();

        if ($conflictSlot !== null) {
            $teacherName = $conflictSlot->assignment?->teacher?->full_name ?? 'El docente';
            $conflictGroup = $conflictSlot->group?->name ?? 'otro grupo';
            $conflictSubject = $conflictSlot->assignment?->subject?->code ?? 'otra materia';

            return [
                'ok' => false,
                'message' => "Conflicto de docente: {$teacherName} ya tiene clase asignada en el grupo {$conflictGroup} ({$conflictSubject}) el {$dayName} de {$timeBlock}.",
            ];
        }

        $blockIndexMap = array_flip(ScheduleSlot::TIME_BLOCKS);
        $targetIdx = $blockIndexMap[$timeBlock] ?? null;

        if ($targetIdx !== null) {
            $sameDaySlots = ScheduleSlot::query()
                ->where('period_id', $period->id)
                ->where('group_id', $group->id)
                ->where('day_of_week', $dayOfWeek)
                ->when(! empty($ignoreIds), fn ($q) => $q->whereNotIn('id', $ignoreIds))
                ->whereHas('assignment', fn ($q) => $q->where('subject_id', $assignment->subject_id))
                ->get();

            if ($sameDaySlots->count() >= 2) {
                return [
                    'ok' => false,
                    'message' => "La asignatura {$assignment->subject->code} ya tiene 2 horas asignadas el {$dayName} en {$group->name}.",
                ];
            }

            if ($sameDaySlots->count() === 1) {
                $existingSlot = $sameDaySlots->first();
                $existingIdx = $blockIndexMap[$existingSlot->time_block] ?? null;

                if ($existingIdx !== null && abs($targetIdx - $existingIdx) !== 1) {
                    return [
                        'ok' => false,
                        'message' => "Horario intercalado no permitido: {$assignment->subject->code} ya está asignada en {$group->name} el {$dayName} de {$existingSlot->time_block}. Las 2 horas del mismo día deben ser correlativas (juntas).",
                    ];
                }
            }
        }

        return ['ok' => true, 'message' => null];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function assignManualSlot(
        Period $period,
        Group $group,
        int $dayOfWeek,
        string $timeBlock,
        ?PeriodSubjectAssignment $assignment
    ): array {
        $existingSlot = ScheduleSlot::query()
            ->where('period_id', $period->id)
            ->where('group_id', $group->id)
            ->where('day_of_week', $dayOfWeek)
            ->where('time_block', $timeBlock)
            ->first();

        $validation = $this->validateSlotAssignment(
            $period,
            $group,
            $dayOfWeek,
            $timeBlock,
            $assignment,
            $existingSlot?->id
        );

        if (! $validation['ok']) {
            return [
                'ok' => false,
                'message' => (string) $validation['message'],
            ];
        }

        if ($assignment === null) {
            if ($existingSlot !== null && $existingSlot->global_block_id === null) {
                $existingSlot->delete();
            }

            return [
                'ok' => true,
                'message' => 'Bloque liberado correctamente.',
            ];
        }

        ScheduleSlot::query()->updateOrCreate(
            [
                'period_id' => $period->id,
                'group_id' => $group->id,
                'day_of_week' => $dayOfWeek,
                'time_block' => $timeBlock,
            ],
            [
                'period_subject_assignment_id' => $assignment->id,
                'global_block_id' => null,
            ]
        );

        return [
            'ok' => true,
            'message' => 'Celda actualizada correctamente.',
        ];
    }

    /**
     * @return array{ok: bool, message: string}
     */
    public function moveOrSwapWithinGroup(
        Period $period,
        Group $group,
        int $sourceDay,
        string $sourceTimeBlock,
        int $targetDay,
        string $targetTimeBlock
    ): array {
        if ($sourceDay === $targetDay && $sourceTimeBlock === $targetTimeBlock) {
            return ['ok' => false, 'message' => 'El origen y el destino son la misma celda.'];
        }

        $sourceSlot = ScheduleSlot::query()
            ->with(['assignment.subject', 'assignment.teacher'])
            ->where('period_id', $period->id)
            ->where('group_id', $group->id)
            ->where('day_of_week', $sourceDay)
            ->where('time_block', $sourceTimeBlock)
            ->first();

        if ($sourceSlot === null || $sourceSlot->assignment === null) {
            return ['ok' => false, 'message' => 'No hay una materia asignada en la celda origen.'];
        }

        $targetSlot = ScheduleSlot::query()
            ->with(['assignment.subject', 'assignment.teacher'])
            ->where('period_id', $period->id)
            ->where('group_id', $group->id)
            ->where('day_of_week', $targetDay)
            ->where('time_block', $targetTimeBlock)
            ->first();

        if ($targetSlot !== null && $targetSlot->global_block_id !== null) {
            return ['ok' => false, 'message' => 'No puedes mover una clase hacia un bloque global institucional.'];
        }

        $ignoreIds = array_values(array_filter([$sourceSlot->id, $targetSlot?->id]));

        $forwardCheck = $this->validateSlotAssignment(
            $period,
            $group,
            $targetDay,
            $targetTimeBlock,
            $sourceSlot->assignment,
            $ignoreIds
        );
        if (! $forwardCheck['ok']) {
            return ['ok' => false, 'message' => (string) $forwardCheck['message']];
        }

        if ($targetSlot !== null && $targetSlot->assignment !== null) {
            $reverseCheck = $this->validateSlotAssignment(
                $period,
                $group,
                $sourceDay,
                $sourceTimeBlock,
                $targetSlot->assignment,
                $ignoreIds
            );
            if (! $reverseCheck['ok']) {
                return ['ok' => false, 'message' => (string) $reverseCheck['message']];
            }
        }

        DB::transaction(function () use ($period, $group, $sourceSlot, $targetSlot, $sourceDay, $sourceTimeBlock, $targetDay, $targetTimeBlock): void {
            $sourceAssignmentId = $sourceSlot->period_subject_assignment_id;
            $targetAssignmentId = $targetSlot?->period_subject_assignment_id;

            ScheduleSlot::query()->updateOrCreate(
                [
                    'period_id' => $period->id,
                    'group_id' => $group->id,
                    'day_of_week' => $targetDay,
                    'time_block' => $targetTimeBlock,
                ],
                [
                    'period_subject_assignment_id' => $sourceAssignmentId,
                    'global_block_id' => null,
                ]
            );

            if ($targetAssignmentId !== null) {
                ScheduleSlot::query()->updateOrCreate(
                    [
                        'period_id' => $period->id,
                        'group_id' => $group->id,
                        'day_of_week' => $sourceDay,
                        'time_block' => $sourceTimeBlock,
                    ],
                    [
                        'period_subject_assignment_id' => $targetAssignmentId,
                        'global_block_id' => null,
                    ]
                );
            } else {
                $sourceSlot->delete();
            }
        });

        return [
            'ok' => true,
            'message' => $targetSlot?->assignment ? 'Bloques intercambiados correctamente.' : 'Clase movida correctamente.',
        ];
    }

    private function canPlaceSubjectOnDay(array $grid, int $gid, int $day, int $bIdx, int $sid, int $weeklyHours): bool
    {
        $existingBlocks = [];
        foreach ($grid[$gid][$day] as $idx => $cell) {
            if ($cell !== null && $cell['type'] === 'class' && $cell['subject_id'] === $sid) {
                $existingBlocks[] = $idx;
            }
        }

        $count = count($existingBlocks);
        if ($count === 0) {
            return true;
        }

        if ($count === 1) {
            return abs($bIdx - $existingBlocks[0]) === 1;
        }

        if ($weeklyHours > 10) {
            $minIdx = min($existingBlocks);
            $maxIdx = max($existingBlocks);

            return $bIdx === ($minIdx - 1) || $bIdx === ($maxIdx + 1);
        }

        return false;
    }

    /**
     * @param  array<string, mixed>  $task
     * @return array{0: int, 1: int}|null
     */
    private function findBestSlotForTask(
        array $task,
        array $grid,
        array $teacherBusy,
        array $days,
        array $blocks,
        bool $randomize = false
    ): ?array {
        $gid = $task['group_id'];
        $tid = $task['teacher_id'];
        $sid = $task['subject_id'];
        $weeklyHours = $task['weekly_hours'];

        $bestScore = PHP_INT_MAX;
        $bestSlot = null;

        foreach ($days as $day) {
            $groupDayCount = 0;
            $subjectDayCount = 0;
            foreach ($blocks as $bIdx => $_) {
                $cell = $grid[$gid][$day][$bIdx];
                if ($cell !== null && $cell['type'] === 'class') {
                    $groupDayCount++;
                    if ($cell['subject_id'] === $sid) {
                        $subjectDayCount++;
                    }
                }
            }

            foreach ($blocks as $bIdx => $_) {
                if ($grid[$gid][$day][$bIdx] !== null) {
                    continue;
                }
                if (isset($teacherBusy[$tid][$day][$bIdx])) {
                    continue;
                }
                if (! $this->canPlaceSubjectOnDay($grid, $gid, $day, $bIdx, $sid, $weeklyHours)) {
                    continue;
                }

                $score = 0;

                $emptyAbove = 0;
                for ($k = 0; $k < $bIdx; $k++) {
                    if ($grid[$gid][$day][$k] === null) {
                        $emptyAbove++;
                    }
                }
                $score += $emptyAbove * 300;
                $score += $bIdx * 10;

                if ($subjectDayCount === 1) {
                    $score += 20;
                }

                $score += $groupDayCount * 35;

                $teacherDayLoad = 0;
                foreach ($blocks as $tbIdx => $_2) {
                    if (isset($teacherBusy[$tid][$day][$tbIdx])) {
                        $teacherDayLoad++;
                    }
                }
                $score += $teacherDayLoad * 3;

                if ($randomize) {
                    $score += random_int(0, 18);
                }

                if ($score < $bestScore) {
                    $bestScore = $score;
                    $bestSlot = [$day, $bIdx];
                }
            }
        }

        return $bestSlot;
    }

    /**
     * @param  array<string, mixed>  $targetTask
     * @param  array<string, array<string, mixed>>  $taskMap
     */
    private function repairPlaceTask(
        array $targetTask,
        array $taskMap,
        array &$grid,
        array &$teacherBusy,
        array $days,
        array $blocks,
        bool $randomize = false
    ): bool {
        $gid = $targetTask['group_id'];
        $tid = $targetTask['teacher_id'];
        $sid = $targetTask['subject_id'];
        $weeklyHours = $targetTask['weekly_hours'];

        foreach ($days as $day) {
            foreach ($blocks as $bIdx => $_) {
                if ($grid[$gid][$day][$bIdx] !== null) {
                    continue;
                }
                if (! $this->canPlaceSubjectOnDay($grid, $gid, $day, $bIdx, $sid, $weeklyHours)) {
                    continue;
                }

                if (! isset($teacherBusy[$tid][$day][$bIdx])) {
                    $this->placeInGrid($targetTask, $day, $bIdx, $grid, $teacherBusy);

                    return true;
                }

                $otherGid = $teacherBusy[$tid][$day][$bIdx];
                $otherCell = $grid[$otherGid][$day][$bIdx];
                if ($otherCell === null || $otherCell['type'] !== 'class') {
                    continue;
                }

                $otherTask = $taskMap[$otherCell['task_key']];
                if (! $this->canRemoveWithoutSplitting($grid, $otherGid, $day, $bIdx, $otherTask['subject_id'])) {
                    continue;
                }

                $this->removeFromGrid($otherTask, $day, $bIdx, $grid, $teacherBusy);

                $newSlotForOther = $this->findBestSlotForTask($otherTask, $grid, $teacherBusy, $days, $blocks, $randomize);
                if ($newSlotForOther !== null && ($newSlotForOther[0] !== $day || $newSlotForOther[1] !== $bIdx)) {
                    [$newDay, $newBIdx] = $newSlotForOther;
                    $this->placeInGrid($otherTask, $newDay, $newBIdx, $grid, $teacherBusy);
                    $this->placeInGrid($targetTask, $day, $bIdx, $grid, $teacherBusy);

                    return true;
                }

                $this->placeInGrid($otherTask, $day, $bIdx, $grid, $teacherBusy);
            }
        }

        foreach ($days as $day) {
            foreach ($blocks as $bIdx => $_) {
                if (isset($teacherBusy[$tid][$day][$bIdx])) {
                    continue;
                }

                $blockingCell = $grid[$gid][$day][$bIdx];
                if ($blockingCell === null || $blockingCell['type'] !== 'class') {
                    continue;
                }

                $blockingTask = $taskMap[$blockingCell['task_key']];
                if (! $this->canRemoveWithoutSplitting($grid, $gid, $day, $bIdx, $blockingTask['subject_id'])) {
                    continue;
                }

                $this->removeFromGrid($blockingTask, $day, $bIdx, $grid, $teacherBusy);

                if ($this->canPlaceSubjectOnDay($grid, $gid, $day, $bIdx, $sid, $weeklyHours)) {
                    $newSlotForBlocking = $this->findBestSlotForTask($blockingTask, $grid, $teacherBusy, $days, $blocks, $randomize);
                    if ($newSlotForBlocking !== null && ($newSlotForBlocking[0] !== $day || $newSlotForBlocking[1] !== $bIdx)) {
                        [$newDay, $newBIdx] = $newSlotForBlocking;
                        $this->placeInGrid($blockingTask, $newDay, $newBIdx, $grid, $teacherBusy);
                        $this->placeInGrid($targetTask, $day, $bIdx, $grid, $teacherBusy);

                        return true;
                    }
                }

                $this->placeInGrid($blockingTask, $day, $bIdx, $grid, $teacherBusy);
            }
        }

        return false;
    }

    private function compactGroupSchedules(
        array $groupIds,
        array $taskMap,
        array &$grid,
        array &$teacherBusy,
        array $days,
        array $blocks
    ): void {
        $blockCount = count($blocks);

        foreach ($groupIds as $gid) {
            foreach ($days as $day) {
                $moved = true;
                while ($moved) {
                    $moved = false;
                    for ($bIdx = 1; $bIdx < $blockCount; $bIdx++) {
                        $cell = $grid[$gid][$day][$bIdx];
                        if ($cell === null || $cell['type'] !== 'class') {
                            continue;
                        }

                        $task = $taskMap[$cell['task_key']];
                        $sid = $task['subject_id'];

                        $nextCell = $grid[$gid][$day][$bIdx + 1] ?? null;
                        $isPairStart = $nextCell !== null
                            && $nextCell['type'] === 'class'
                            && $nextCell['subject_id'] === $sid;

                        $prevCell = $grid[$gid][$day][$bIdx - 1] ?? null;
                        if ($prevCell !== null && $prevCell['type'] === 'class' && $prevCell['subject_id'] === $sid) {
                            continue;
                        }

                        if ($isPairStart) {
                            $nextTask = $taskMap[$nextCell['task_key']];

                            for ($targetIdx = 0; $targetIdx < $bIdx; $targetIdx++) {
                                $t1Free = $grid[$gid][$day][$targetIdx] === null && ! isset($teacherBusy[$task['teacher_id']][$day][$targetIdx]);
                                $t2Ok = ($targetIdx + 1 === $bIdx)
                                    ? (! isset($teacherBusy[$nextTask['teacher_id']][$day][$targetIdx + 1]) || $teacherBusy[$nextTask['teacher_id']][$day][$targetIdx + 1] === $gid)
                                    : ($grid[$gid][$day][$targetIdx + 1] === null && ! isset($teacherBusy[$nextTask['teacher_id']][$day][$targetIdx + 1]));

                                if (! $t1Free || ! $t2Ok) {
                                    continue;
                                }

                                $this->removeFromGrid($task, $day, $bIdx, $grid, $teacherBusy);
                                $this->removeFromGrid($nextTask, $day, $bIdx + 1, $grid, $teacherBusy);
                                $this->placeInGrid($task, $day, $targetIdx, $grid, $teacherBusy);
                                $this->placeInGrid($nextTask, $day, $targetIdx + 1, $grid, $teacherBusy);
                                $moved = true;
                                break;
                            }
                        } else {
                            for ($targetIdx = 0; $targetIdx < $bIdx; $targetIdx++) {
                                if ($grid[$gid][$day][$targetIdx] !== null) {
                                    continue;
                                }
                                if (isset($teacherBusy[$task['teacher_id']][$day][$targetIdx])) {
                                    continue;
                                }

                                $this->removeFromGrid($task, $day, $bIdx, $grid, $teacherBusy);
                                $this->placeInGrid($task, $day, $targetIdx, $grid, $teacherBusy);
                                $moved = true;
                                break;
                            }
                        }
                    }
                }
            }
        }
    }

    private function canRemoveWithoutSplitting(array $grid, int $gid, int $day, int $bIdx, int $sid): bool
    {
        $indices = [];
        foreach ($grid[$gid][$day] as $idx => $cell) {
            if ($idx !== $bIdx && $cell !== null && $cell['type'] === 'class' && $cell['subject_id'] === $sid) {
                $indices[] = $idx;
            }
        }

        if (count($indices) <= 1) {
            return true;
        }

        sort($indices);
        for ($i = 1, $len = count($indices); $i < $len; $i++) {
            if ($indices[$i] !== $indices[$i - 1] + 1) {
                return false;
            }
        }

        return true;
    }

    private function evaluateGridSoftPenalty(array $grid, array $groupIds, array $days, array $blocks): int
    {
        $penalty = 0;
        foreach ($groupIds as $gid) {
            foreach ($days as $day) {
                $subjectBlocks = [];
                $lastClassIdx = -1;
                foreach ($blocks as $bIdx => $_) {
                    $cell = $grid[$gid][$day][$bIdx];
                    if ($cell !== null && $cell['type'] === 'class') {
                        $lastClassIdx = $bIdx;
                        $subjectBlocks[$cell['subject_id']][] = $bIdx;
                    }
                }

                for ($i = 0; $i < $lastClassIdx; $i++) {
                    if ($grid[$gid][$day][$i] === null) {
                        $penalty += 500;
                    }
                }

                foreach ($subjectBlocks as $indices) {
                    $count = count($indices);
                    if ($count > 2) {
                        $penalty += ($count - 2) * 1000;
                    }
                    if ($count === 2 && abs($indices[1] - $indices[0]) !== 1) {
                        $penalty += 50000;
                    }
                }
            }
        }

        return $penalty;
    }

    private function currentScheduleSignature(Period $period): string
    {
        $items = ScheduleSlot::query()
            ->where('period_id', $period->id)
            ->whereNotNull('period_subject_assignment_id')
            ->orderBy('group_id')
            ->orderBy('day_of_week')
            ->orderBy('time_block')
            ->get(['group_id', 'day_of_week', 'time_block', 'period_subject_assignment_id'])
            ->map(fn (ScheduleSlot $s): string => "{$s->group_id}:{$s->day_of_week}:{$s->time_block}:{$s->period_subject_assignment_id}")
            ->all();

        return implode('|', $items);
    }

    private function gridSignature(array $grid, array $groupIds, array $days, array $blocks): string
    {
        sort($groupIds);
        $items = [];
        foreach ($groupIds as $gid) {
            foreach ($days as $day) {
                foreach ($blocks as $bIdx => $tb) {
                    $cell = $grid[$gid][$day][$bIdx] ?? null;
                    if ($cell !== null && $cell['type'] === 'class') {
                        $items[] = "{$gid}:{$day}:{$tb}:{$cell['assignment_id']}";
                    }
                }
            }
        }

        return implode('|', $items);
    }

    private function placeInGrid(
        array $task,
        int $day,
        int $bIdx,
        array &$grid,
        array &$teacherBusy
    ): void {
        $grid[$task['group_id']][$day][$bIdx] = [
            'type' => 'class',
            'task_key' => $task['task_key'],
            'assignment_id' => $task['assignment_id'],
            'teacher_id' => $task['teacher_id'],
            'subject_id' => $task['subject_id'],
        ];
        $teacherBusy[$task['teacher_id']][$day][$bIdx] = $task['group_id'];
    }

    private function removeFromGrid(
        array $task,
        int $day,
        int $bIdx,
        array &$grid,
        array &$teacherBusy
    ): void {
        $grid[$task['group_id']][$day][$bIdx] = null;
        unset($teacherBusy[$task['teacher_id']][$day][$bIdx]);
    }
}
