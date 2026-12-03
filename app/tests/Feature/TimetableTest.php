<?php

namespace Tests\Feature;

use App\Models\Group;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\ScheduleSlot;
use App\Models\User;
use App\Services\ScheduleExportService;
use App\Services\ScheduleGeneratorService;
use Database\Seeders\RolesAndUsersSeeder;
use Database\Seeders\TimetableSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TimetableTest extends TestCase
{
    use RefreshDatabase;

    public function test_period_type_filters_groups_dynamically(): void
    {
        $this->seed(TimetableSeeder::class);

        $periodA = Period::where('type', 'A')->firstOrFail();
        $periodB = Period::where('type', 'B')->firstOrFail();

        $gradesA = $periodA->activeGroups()->pluck('grade')->unique()->sort()->values()->all();
        $gradesB = $periodB->activeGroups()->pluck('grade')->unique()->sort()->values()->all();

        $this->assertSame([1, 3, 5], $gradesA);
        $this->assertSame([2, 4, 6], $gradesB);
        $this->assertSame(['2A', '2B', '4A', '4B', '6A'], $periodB->activeGroups()->pluck('name')->all());

        // Verificar distribución de horas totales impares entre grupos (ej. 7 hrs entre 2A y 2B => 4 + 3)
        $groups2 = $periodB->activeGroups()->where('grade', 2)->values();
        $oddDist = PeriodSubjectAssignment::distributeHoursAcrossGroups(7, $groups2);
        $this->assertSame(7, array_sum($oddDist));
        $this->assertSame([4, 3], array_values($oddDist));
    }

    public function test_generator_distributes_grade_assignments_to_groups_with_all_constraints(): void
    {
        $this->seed(TimetableSeeder::class);

        $periodB = Period::where('type', 'B')->firstOrFail();
        $result = app(ScheduleGeneratorService::class)->generate($periodB);

        $this->assertSame(160, $result['total_required_hours']);
        $this->assertSame(160, $result['total_assigned_hours']);
        $this->assertEmpty($result['unplaced']);
        $this->assertSame(10, $result['global_slots_created']); // 2 bloques globales * 5 grupos

        $slots = ScheduleSlot::with(['assignment.subject', 'assignment.teacher', 'globalBlock', 'group'])
            ->where('period_id', $periodB->id)
            ->get();

        // 1. Verificar bloques globales en los 5 grupos
        $tutorSlots = $slots->filter(fn (ScheduleSlot $s): bool => $s->globalBlock?->name === 'TUTOR RESPONSABLE');
        $colegiadoSlots = $slots->filter(fn (ScheduleSlot $s): bool => $s->globalBlock?->name === 'TRABAJO COLEGIADO');
        $this->assertCount(5, $tutorSlots);
        $this->assertCount(5, $colegiadoSlots);

        foreach ($tutorSlots as $s) {
            $this->assertSame(2, $s->day_of_week);
            $this->assertSame('15:00-16:00', $s->time_block);
            $this->assertNull($s->period_subject_assignment_id);
        }

        // 2. Cero empalmes de docente en todo el horario
        $teacherSlots = [];
        foreach ($slots as $slot) {
            if ($slot->assignment === null) {
                continue;
            }
            $key = "{$slot->assignment->teacher_id}|{$slot->day_of_week}|{$slot->time_block}";
            $this->assertArrayNotHasKey(
                $key,
                $teacherSlots,
                "Empalme de docente detectado en {$key}"
            );
            $teacherSlots[$key] = $slot->group_id;
        }

        // 3. Cumplimiento exacto de horas totales repartidas entre los grupos del grado
        $groups = $periodB->activeGroups();
        $assignments = PeriodSubjectAssignment::where('period_id', $periodB->id)->get();
        foreach ($assignments as $assignment) {
            $matchingGroups = $groups->where('grade', $assignment->grade)->values();
            $distribution = $assignment->hoursPerGroup($matchingGroups);

            $totalForAssignment = $slots->where('period_subject_assignment_id', $assignment->id)->count();
            $this->assertSame($assignment->weekly_hours, $totalForAssignment);

            foreach ($matchingGroups as $group) {
                $placedCount = $slots
                    ->where('period_subject_assignment_id', $assignment->id)
                    ->where('group_id', $group->id)
                    ->count();

                $this->assertSame(
                    $distribution[$group->id],
                    $placedCount,
                    "La asignación {$assignment->id} no cumplió sus horas repartidas en el grupo {$group->name}."
                );
            }
        }

        // 4. Sin más de 2 horas/día, correlativas si son 2, y sin huecos muertos
        $blocksIndex = array_flip(ScheduleSlot::TIME_BLOCKS);
        foreach ($groups as $group) {
            foreach (array_keys(ScheduleSlot::DAYS) as $day) {
                $daySlots = $slots->where('group_id', $group->id)->where('day_of_week', $day);
                $bySubject = [];
                $occupiedIndices = [];

                foreach ($daySlots as $slot) {
                    $idx = $blocksIndex[$slot->time_block];
                    $occupiedIndices[] = $idx;
                    if ($slot->assignment !== null) {
                        $bySubject[$slot->assignment->subject_id][] = $idx;
                    }
                }

                foreach ($bySubject as $indices) {
                    sort($indices);
                    $this->assertLessThanOrEqual(2, count($indices));
                    if (count($indices) === 2) {
                        $this->assertSame(
                            1,
                            $indices[1] - $indices[0],
                            "Horario intercalado detectado en grupo {$group->name}, día {$day}: bloques " . implode(',', $indices)
                        );
                    }
                }

                $classIndices = $daySlots->whereNotNull('period_subject_assignment_id')
                    ->map(fn (ScheduleSlot $s): int => $blocksIndex[$s->time_block])
                    ->sort()
                    ->values()
                    ->all();

                if (! empty($classIndices)) {
                    $maxIdx = max($classIndices);
                    for ($i = 0; $i <= $maxIdx; $i++) {
                        $this->assertContains($i, $occupiedIndices, "Hueco muerto en grupo {$group->name}, día {$day}, bloque {$i}");
                    }
                }
            }
        }
    }

    public function test_manual_edit_rejects_teacher_conflict_wrong_grade_global_block_and_interleaved(): void
    {
        $this->seed(TimetableSeeder::class);

        $periodB = Period::where('type', 'B')->firstOrFail();
        $service = app(ScheduleGeneratorService::class);

        // 1. Conflicto de docente (PEMA 2 en 2° grado lo imparte el mismo docente en 2A y 2B)
        $slot2A = ScheduleSlot::with(['assignment.teacher', 'group'])
            ->where('period_id', $periodB->id)
            ->whereHas('group', fn ($q) => $q->where('name', '2A'))
            ->whereNotNull('period_subject_assignment_id')
            ->firstOrFail();

        $group2B = Group::where('name', '2B')->firstOrFail();
        $sameGradeAssignment = PeriodSubjectAssignment::where('period_id', $periodB->id)
            ->where('grade', 2)
            ->where('teacher_id', $slot2A->assignment->teacher_id)
            ->firstOrFail();

        // Liberar 1 hora en 2B para que no falle por límite de horas, sino específicamente por empalme docente con 2A
        ScheduleSlot::query()
            ->where('period_id', $periodB->id)
            ->where('group_id', $group2B->id)
            ->where('period_subject_assignment_id', $sameGradeAssignment->id)
            ->limit(1)
            ->delete();

        $conflict = $service->assignManualSlot(
            $periodB,
            $group2B,
            $slot2A->day_of_week,
            $slot2A->time_block,
            $sameGradeAssignment
        );

        $this->assertFalse($conflict['ok']);
        $this->assertStringContainsString('Conflicto de docente', $conflict['message']);
        $this->assertStringContainsString('2A', $conflict['message']);

        // 2. Rechazar asignatura de 4° grado en grupo 2B
        $grade4Assignment = PeriodSubjectAssignment::where('period_id', $periodB->id)
            ->where('grade', 4)
            ->firstOrFail();
        $wrongGrade = $service->assignManualSlot($periodB, $group2B, 1, '08:00-09:00', $grade4Assignment);
        $this->assertFalse($wrongGrade['ok']);
        $this->assertStringContainsString('4° grado', $wrongGrade['message']);

        // 3. Protección de bloque global (Martes 15:00-16:00 TUTOR RESPONSABLE)
        $globalCheck = $service->assignManualSlot($periodB, $group2B, 2, '15:00-16:00', $sameGradeAssignment);
        $this->assertFalse($globalCheck['ok']);
        $this->assertStringContainsString('TUTOR RESPONSABLE', $globalCheck['message']);

        // 4. Rechazar sobrecarga de horas (no permitir asignar más horas de las configuradas para la asignatura/grupo)
        $pemaAssignment = PeriodSubjectAssignment::where('period_id', $periodB->id)
            ->where('grade', 2)
            ->whereHas('subject', fn ($q) => $q->where('code', 'PEMA 2'))
            ->firstOrFail();

        $freeSlot2B = null;
        foreach (array_keys(ScheduleSlot::DAYS) as $day) {
            foreach (ScheduleSlot::TIME_BLOCKS as $tb) {
                $exists = ScheduleSlot::where('period_id', $periodB->id)
                    ->where('group_id', $group2B->id)
                    ->where('day_of_week', $day)
                    ->where('time_block', $tb)
                    ->exists();
                if (! $exists) {
                    $freeSlot2B = [$day, $tb];
                    break 2;
                }
            }
        }
        $this->assertNotNull($freeSlot2B);
        $overload = $service->assignManualSlot($periodB, $group2B, $freeSlot2B[0], $freeSlot2B[1], $pemaAssignment);
        $this->assertFalse($overload['ok']);
        $this->assertStringContainsString('ya no tiene horas disponibles', $overload['message']);

        // Si hay 7/8 horas asignadas (ej. tras liberar 1 en 2B), debe permitir asignar la 8va hora disponible incluso en 2A si no hay empalme ni intercalado
        $group2A = Group::where('name', '2A')->firstOrFail();
        ScheduleSlot::query()
            ->where('period_id', $periodB->id)
            ->where('group_id', $group2B->id)
            ->where('period_subject_assignment_id', $pemaAssignment->id)
            ->limit(1)
            ->delete();
        // Buscar una celda libre en 2A donde PEMA 2 no viole correlatividad ni empalme docente
        $assigned8th = false;
        foreach (array_keys(ScheduleSlot::DAYS) as $day) {
            foreach (ScheduleSlot::TIME_BLOCKS as $tb) {
                $occupied = ScheduleSlot::where('period_id', $periodB->id)
                    ->where('group_id', $group2A->id)
                    ->where('day_of_week', $day)
                    ->where('time_block', $tb)
                    ->exists();
                if ($occupied) {
                    continue;
                }
                $try8th = $service->assignManualSlot($periodB, $group2A, $day, $tb, $pemaAssignment);
                if ($try8th['ok']) {
                    $assigned8th = true;
                    break 2;
                }
            }
        }
        $this->assertTrue($assigned8th);

        // Permitir mover una clase existente de PEMA 2 a una celda libre dentro de 2B sin aumentar sus horas
        $existingPemaSlot2B = ScheduleSlot::where('period_id', $periodB->id)
            ->where('group_id', $group2B->id)
            ->where('period_subject_assignment_id', $pemaAssignment->id)
            ->firstOrFail();

        // Buscar celda destino libre donde no rompa correlatividad ni empalme docente
        $movedOk = false;
        foreach (array_keys(ScheduleSlot::DAYS) as $day) {
            foreach (ScheduleSlot::TIME_BLOCKS as $tb) {
                if ($day === $existingPemaSlot2B->day_of_week && $tb === $existingPemaSlot2B->time_block) {
                    continue;
                }
                $res = $service->moveOrSwapWithinGroup(
                    $periodB,
                    $group2B,
                    $existingPemaSlot2B->day_of_week,
                    $existingPemaSlot2B->time_block,
                    $day,
                    $tb
                );
                if ($res['ok']) {
                    $movedOk = true;
                    break 2;
                }
            }
        }
        $this->assertTrue($movedOk);

        // 5. Rechazo de horario intercalado y aceptación de horario correlativo
        ScheduleSlot::query()->where('period_id', $periodB->id)->where('day_of_week', 1)->whereNull('global_block_id')->delete();
        // Liberar 2 horas de $sameGradeAssignment para poder probar colocar 2 en lunes sin exceder su total semanal
        ScheduleSlot::query()->where('period_id', $periodB->id)->where('group_id', $group2B->id)->where('period_subject_assignment_id', $sameGradeAssignment->id)->delete();
        $firstOk = $service->assignManualSlot($periodB, $group2B, 1, '08:00-09:00', $sameGradeAssignment);
        $this->assertTrue($firstOk['ok']);

        $interleavedFail = $service->assignManualSlot($periodB, $group2B, 1, '10:00-11:00', $sameGradeAssignment);
        $this->assertFalse($interleavedFail['ok']);
        $this->assertStringContainsString('intercalado', strtolower($interleavedFail['message']));

        $correlativeOk = $service->assignManualSlot($periodB, $group2B, 1, '09:00-10:00', $sameGradeAssignment);
        $this->assertTrue($correlativeOk['ok']);
    }

    public function test_excel_and_pdf_exports_generate_valid_files(): void
    {
        $this->seed(TimetableSeeder::class);

        $periodB = Period::where('type', 'B')->firstOrFail();
        $exporter = app(ScheduleExportService::class);

        $xlsxPath = $exporter->exportExcel($periodB);
        $this->assertFileExists($xlsxPath);
        $this->assertGreaterThan(1000, filesize($xlsxPath));
        @unlink($xlsxPath);

        $pdfBytes = $exporter->exportPdf($periodB)->output();
        $this->assertStringStartsWith('%PDF-', $pdfBytes);
    }

    public function test_superuser_can_access_timetabling_pages_and_resources(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        $this->seed(TimetableSeeder::class);

        $superuser = User::where('email', 'superuser@cobach.local')->firstOrFail();
        $this->actingAs($superuser);

        foreach ([
            '/admin/teachers',
            '/admin/subjects',
            '/admin/groups',
            '/admin/period-subject-assignments',
            '/admin/period-subject-assignments/create',
            '/admin/periods',
            '/admin/periods/create',
        ] as $url) {
            $res = $this->get($url);
            $this->assertSame(200, $res->status(), "URL {$url} redirected to: " . $res->headers->get('Location'));
        }

        $dashboard = $this->get('/admin');
        $dashboard->assertOk();
        $dashboard->assertSee('Periodo Escolar Activo');
        $dashboard->assertSee('Cobertura de Horario');
        $dashboard->assertSee('Carga Horaria por Docente');
        $dashboard->assertSee('Distribución de Bloques por Día');
        $dashboard->assertSee('Estado de Carga Académica');
        $dashboard->assertDontSee('v5.12.4');

        $response = $this->get('/admin/general-schedule-page');
        $response->assertOk();
        $response->assertSee('cobach-fullcalendar');
        $response->assertSee('TUTOR RESPONSABLE');
        $response->assertSee('PEMA 2');
        $response->assertSee('Carlos Mendoza Ríos');
        $response->assertSee('2°');
        $response->assertSee('2A');
        $response->assertSee('6A');

        $matrixResponse = $this->get('/admin/general-schedule-page?viewMode=matrix');
        $matrixResponse->assertOk();
        $matrixResponse->assertSee('LUNES');
        $matrixResponse->assertSee('MARTES');
        $matrixResponse->assertSee('TUTOR RESPONSABLE');
        $matrixResponse->assertSee('TRABAJO COLEGIADO');
        $matrixResponse->assertSee('PEMA 2');
    }

    public function test_regenerating_schedule_reorganizes_into_a_different_valid_layout(): void
    {
        $this->seed(TimetableSeeder::class);

        $periodB = Period::where('type', 'B')->firstOrFail();

        $snapshotBefore = ScheduleSlot::query()
            ->where('period_id', $periodB->id)
            ->whereNotNull('period_subject_assignment_id')
            ->orderBy('group_id')
            ->orderBy('day_of_week')
            ->orderBy('time_block')
            ->get(['group_id', 'day_of_week', 'time_block', 'period_subject_assignment_id'])
            ->toJson();

        $result = app(ScheduleGeneratorService::class)->generate($periodB);

        $this->assertSame(160, $result['total_required_hours']);
        $this->assertSame(160, $result['total_assigned_hours']);
        $this->assertEmpty($result['unplaced']);

        $snapshotAfter = ScheduleSlot::query()
            ->where('period_id', $periodB->id)
            ->whereNotNull('period_subject_assignment_id')
            ->orderBy('group_id')
            ->orderBy('day_of_week')
            ->orderBy('time_block')
            ->get(['group_id', 'day_of_week', 'time_block', 'period_subject_assignment_id'])
            ->toJson();

        $this->assertNotSame($snapshotBefore, $snapshotAfter);

        $slotsAfter = ScheduleSlot::with('assignment')
            ->where('period_id', $periodB->id)
            ->whereNotNull('period_subject_assignment_id')
            ->get();

        $blocksIndex = array_flip(ScheduleSlot::TIME_BLOCKS);
        foreach ($periodB->activeGroups() as $group) {
            foreach (array_keys(ScheduleSlot::DAYS) as $day) {
                $bySubject = [];
                foreach ($slotsAfter->where('group_id', $group->id)->where('day_of_week', $day) as $s) {
                    $bySubject[$s->assignment->subject_id][] = $blocksIndex[$s->time_block];
                }
                foreach ($bySubject as $indices) {
                    sort($indices);
                    $this->assertLessThanOrEqual(2, count($indices));
                    if (count($indices) === 2) {
                        $this->assertSame(1, $indices[1] - $indices[0]);
                    }
                }
            }
        }
    }

    public function test_administrador_can_access_timetabling_pages_and_resources(): void
    {
        $this->seed(RolesAndUsersSeeder::class);
        $this->seed(TimetableSeeder::class);

        $admin = User::where('email', 'admin@cobach.local')->firstOrFail();
        $this->actingAs($admin);

        foreach ([
            '/admin/teachers',
            '/admin/subjects',
            '/admin/groups',
            '/admin/period-subject-assignments',
            '/admin/period-subject-assignments/create',
            '/admin/periods',
            '/admin/periods/create',
            '/admin/general-schedule-page',
        ] as $url) {
            $res = $this->get($url);
            $this->assertSame(200, $res->status(), "URL {$url} redirected to: " . $res->headers->get('Location'));
        }
    }
}
