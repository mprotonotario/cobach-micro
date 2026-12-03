<?php

namespace Database\Seeders;

use App\Models\GlobalBlock;
use App\Models\Group;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\ScheduleGeneratorService;
use Illuminate\Database\Seeder;

class TimetableSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Grupos para Periodo A (1, 3, 5) y Periodo B (2, 4, 6)
        $groupsData = [
            ['grade' => 1, 'letter' => 'A'],
            ['grade' => 1, 'letter' => 'B'],
            ['grade' => 3, 'letter' => 'A'],
            ['grade' => 3, 'letter' => 'B'],
            ['grade' => 5, 'letter' => 'A'],
            ['grade' => 2, 'letter' => 'A'],
            ['grade' => 2, 'letter' => 'B'],
            ['grade' => 4, 'letter' => 'A'],
            ['grade' => 4, 'letter' => 'B'],
            ['grade' => 6, 'letter' => 'A'],
        ];

        foreach ($groupsData as $g) {
            Group::firstOrCreate(
                ['grade' => $g['grade'], 'letter' => $g['letter']],
                [
                    'name' => $g['grade'] . $g['letter'],
                    'period_type' => in_array($g['grade'], [1, 3, 5], true) ? 'A' : 'B',
                ]
            );
        }

        // 2. Periodos Escolares
        Period::firstOrCreate(
            ['name' => '2026-2027 A'],
            ['type' => 'A', 'is_active' => false]
        );

        $periodB = Period::updateOrCreate(
            ['name' => '2026-2027 B'],
            ['type' => 'B', 'is_active' => true]
        );

        // 3. Docentes de ejemplo
        $teachersData = [
            'mat' => ['first_name' => 'Carlos', 'last_name' => 'Mendoza Ríos', 'email' => 'c.mendoza@cobach.local'],
            'mat2' => ['first_name' => 'Laura', 'last_name' => 'Salazar Vega', 'email' => 'l.salazar@cobach.local'],
            'len' => ['first_name' => 'Sofía', 'last_name' => 'Navarro Cruz', 'email' => 's.navarro@cobach.local'],
            'ing' => ['first_name' => 'Ricardo', 'last_name' => 'Paredes Luna', 'email' => 'r.paredes@cobach.local'],
            'hum' => ['first_name' => 'Patricia', 'last_name' => 'Ibarra Soto', 'email' => 'p.ibarra@cobach.local'],
            'his' => ['first_name' => 'Fernando', 'last_name' => 'Ortega Díaz', 'email' => 'f.ortega@cobach.local'],
            'cie' => ['first_name' => 'Valeria', 'last_name' => 'Campos León', 'email' => 'v.campos@cobach.local'],
            'qui' => ['first_name' => 'Jorge', 'last_name' => 'Ruiz Morales', 'email' => 'j.ruiz@cobach.local'],
            'tic' => ['first_name' => 'Andrea', 'last_name' => 'Torres Silva', 'email' => 'a.torres@cobach.local'],
            'red' => ['first_name' => 'Miguel', 'last_name' => 'Herrera Gómez', 'email' => 'm.herrera@cobach.local'],
        ];

        $teachers = [];
        foreach ($teachersData as $key => $t) {
            $teachers[$key] = Teacher::firstOrCreate(
                ['email' => $t['email']],
                [
                    'first_name' => $t['first_name'],
                    'last_name' => $t['last_name'],
                    'max_weekly_hours' => 40,
                    'is_active' => true,
                ]
            );
        }

        // 4. Catálogo de Asignaturas con colores pastel tipo sábana
        $subjectsData = [
            'PEMA 2' => ['name' => 'Pensamiento Matemático 2', 'color_hex' => '#FDE9D9'],
            'TMSI' => ['name' => 'Temas Selectos de Matemáticas I', 'color_hex' => '#FDE9D9'],
            'TSM II' => ['name' => 'Temas Selectos de Matemáticas II', 'color_hex' => '#FDE9D9'],
            'TPV II' => ['name' => 'Taller de Probabilidad y Estadística II', 'color_hex' => '#FDE9D9'],

            'LEYCO 2' => ['name' => 'Lengua y Comunicación 2', 'color_hex' => '#EBF1DE'],
            'PEM LIT' => ['name' => 'Pensamiento Literario', 'color_hex' => '#EBF1DE'],
            'INGLES 2' => ['name' => 'Inglés 2', 'color_hex' => '#EBF1DE'],
            'INGLES 4' => ['name' => 'Inglés 4', 'color_hex' => '#EBF1DE'],
            'COM SOC 2' => ['name' => 'Comunicación y Sociedad 2', 'color_hex' => '#EBF1DE'],

            'P. FILOSOFICO 2' => ['name' => 'Pensamiento Filosófico 2', 'color_hex' => '#DAEEF3'],
            'SOCIALES 2' => ['name' => 'Ciencias Sociales 2', 'color_hex' => '#DAEEF3'],
            'C. HISTORICA 1' => ['name' => 'Conciencia Histórica 1', 'color_hex' => '#DAEEF3'],
            'FUND ADMIN 2' => ['name' => 'Fundamentos de Administración 2', 'color_hex' => '#DAEEF3'],
            'C. HISTORICA 3' => ['name' => 'Conciencia Histórica 3', 'color_hex' => '#DAEEF3'],

            'C. NATURALES 2' => ['name' => 'Ciencias Naturales 2', 'color_hex' => '#CCC0DA'],
            'TC' => ['name' => 'Temas de Ciencias', 'color_hex' => '#CCC0DA'],
            'ESPACIO Y SOC' => ['name' => 'Espacio y Sociedad', 'color_hex' => '#CCC0DA'],
            'REAC QUIM' => ['name' => 'Reacciones Químicas', 'color_hex' => '#CCC0DA'],
            'ORGANIS' => ['name' => 'Organismos', 'color_hex' => '#CCC0DA'],
            'SALUD INT II' => ['name' => 'Salud Integral II', 'color_hex' => '#CCC0DA'],

            'C. DIGITAL 2' => ['name' => 'Cultura Digital 2', 'color_hex' => '#E6B8B7'],
            'COM VIR' => ['name' => 'Comunidades Virtuales', 'color_hex' => '#E6B8B7'],
            'MTTO Y REDES' => ['name' => 'Mantenimiento y Redes', 'color_hex' => '#E6B8B7'],
            'PAG WEB' => ['name' => 'Páginas Web', 'color_hex' => '#E6B8B7'],
            'DISE DIG' => ['name' => 'Diseño Digital', 'color_hex' => '#E6B8B7'],
        ];

        $subjects = [];
        foreach ($subjectsData as $code => $s) {
            $subjects[$code] = Subject::firstOrCreate(
                ['code' => $code],
                ['name' => $s['name'], 'color_hex' => $s['color_hex']]
            );
        }

        // 5. Bloques Globales Institucionales del Periodo B
        GlobalBlock::updateOrCreate(
            ['period_id' => $periodB->id, 'day_of_week' => 2, 'start_time' => '15:00:00'],
            [
                'name' => 'TUTOR RESPONSABLE',
                'end_time' => '16:00:00',
                'color_hex' => '#FFFF00',
            ]
        );

        GlobalBlock::updateOrCreate(
            ['period_id' => $periodB->id, 'day_of_week' => 3, 'start_time' => '15:00:00'],
            [
                'name' => 'TRABAJO COLEGIADO',
                'end_time' => '16:00:00',
                'color_hex' => '#E5E7EB',
            ]
        );

        // 6. Carga Académica por Grado en Periodo B (horas semanales totales de la asignatura en el grado)
        $assignmentsByGrade = [
            2 => [
                ['PEMA 2', 'mat', 8],
                ['LEYCO 2', 'len', 8],
                ['INGLES 2', 'ing', 8],
                ['P. FILOSOFICO 2', 'hum', 8],
                ['SOCIALES 2', 'his', 8],
                ['C. NATURALES 2', 'cie', 8],
                ['C. DIGITAL 2', 'tic', 8],
                ['TC', 'qui', 8],
            ],
            4 => [
                ['TMSI', 'mat2', 8],
                ['PEM LIT', 'len', 8],
                ['INGLES 4', 'ing', 8],
                ['C. HISTORICA 1', 'his', 8],
                ['ESPACIO Y SOC', 'hum', 8],
                ['REAC QUIM', 'qui', 8],
                ['COM VIR', 'tic', 8],
                ['MTTO Y REDES', 'red', 8],
            ],
            6 => [
                ['TSM II', 'mat', 4],
                ['TPV II', 'mat2', 3],
                ['COM SOC 2', 'len', 4],
                ['FUND ADMIN 2', 'hum', 3],
                ['C. HISTORICA 3', 'his', 4],
                ['ORGANIS', 'cie', 3],
                ['SALUD INT II', 'cie', 3],
                ['PAG WEB', 'red', 4],
                ['DISE DIG', 'red', 4],
            ],
        ];

        foreach ($assignmentsByGrade as $grade => $items) {
            foreach ($items as [$subjectCode, $teacherKey, $hours]) {
                PeriodSubjectAssignment::updateOrCreate(
                    [
                        'period_id' => $periodB->id,
                        'grade' => $grade,
                        'subject_id' => $subjects[$subjectCode]->id,
                    ],
                    [
                        'teacher_id' => $teachers[$teacherKey]->id,
                        'weekly_hours' => $hours,
                    ]
                );
            }
        }

        // 7. Generar automáticamente la sábana inicial del Periodo B
        app(ScheduleGeneratorService::class)->generate($periodB);
    }
}
