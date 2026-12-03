<?php

namespace App\Services;

use App\Models\GlobalBlock;
use App\Models\Group;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\ScheduleSlot;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdfInstance;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Border;
use OpenSpout\Common\Entity\Style\BorderPart;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\CellVerticalAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

class ScheduleExportService
{
    /**
     * Construye todos los datos de la sábana matricial y el resumen de horas para un periodo.
     *
     * @return array<string, mixed>
     */
    public function buildMatrixData(Period $period): array
    {
        $groups = $period->activeGroups();
        $days = ScheduleSlot::DAYS;
        $timeBlocks = ScheduleSlot::TIME_BLOCKS;

        $globalBlocks = $period->globalBlocks()->get();
        $globalBlocksMap = [];
        foreach ($globalBlocks as $gb) {
            $globalBlocksMap[$gb->day_of_week][$gb->time_block] = $gb;
        }

        $slots = ScheduleSlot::query()
            ->with(['assignment.subject', 'assignment.teacher', 'globalBlock', 'group'])
            ->where('period_id', $period->id)
            ->get();

        $cellsMap = [];
        $assignedCountByAssignment = [];
        $assignedCountByAssignmentGroup = [];

        foreach ($slots as $slot) {
            $cellsMap[$slot->group_id][$slot->day_of_week][$slot->time_block] = $slot;
            if ($slot->period_subject_assignment_id !== null) {
                $assignedCountByAssignment[$slot->period_subject_assignment_id] =
                    ($assignedCountByAssignment[$slot->period_subject_assignment_id] ?? 0) + 1;
                $agKey = "{$slot->period_subject_assignment_id}:{$slot->group_id}";
                $assignedCountByAssignmentGroup[$agKey] = ($assignedCountByAssignmentGroup[$agKey] ?? 0) + 1;
            }
        }

        $assignments = PeriodSubjectAssignment::query()
            ->with(['subject', 'teacher'])
            ->where('period_id', $period->id)
            ->whereIn('grade', $groups->pluck('grade')->unique())
            ->get();

        $subjectsGrouped = [];
        $targetHoursByAssignmentGroup = [];
        $totalRequired = 0;
        $totalAssigned = 0;

        foreach ($assignments as $assignment) {
            $subject = $assignment->subject;
            $matchingGroups = $groups->where('grade', $assignment->grade)->values();
            $assigned = $assignedCountByAssignment[$assignment->id] ?? 0;
            $required = (int) $assignment->weekly_hours;
            $hoursDistribution = $assignment->hoursPerGroup($matchingGroups);

            $totalRequired += $required;
            $totalAssigned += $assigned;

            $key = (string) $assignment->id;
            $subjectsGrouped[$key] = [
                'assignment_id' => $assignment->id,
                'subject_id' => $subject->id,
                'code' => $subject->code,
                'name' => $subject->name,
                'grade' => (int) $assignment->grade,
                'grade_label' => "{$assignment->grade}° Grado",
                'teacher_name' => $assignment->teacher->full_name,
                'color_hex' => strtoupper($subject->color_hex ?: '#FDE9D9'),
                'assigned_hours' => $assigned,
                'required_hours' => $required,
                'groups_detail' => [],
            ];

            foreach ($matchingGroups as $mg) {
                $agKey = "{$assignment->id}:{$mg->id}";
                $targetHours = $hoursDistribution[$mg->id] ?? 0;
                $targetHoursByAssignmentGroup[$agKey] = $targetHours;

                $subjectsGrouped[$key]['groups_detail'][] = [
                    'group' => $mg->name,
                    'teacher' => $assignment->teacher->full_name,
                    'assigned' => $assignedCountByAssignmentGroup[$agKey] ?? 0,
                    'required' => $targetHours,
                ];
            }
        }

        // Agrupar el resumen por color_hex (para Excel/PDF) y por grado (para vista estructurada en UI)
        $summaryByColor = [];
        $summaryByGrade = [];

        foreach ($subjectsGrouped as $item) {
            $item['is_complete'] = $item['assigned_hours'] === $item['required_hours'];
            $item['is_missing'] = $item['assigned_hours'] !== $item['required_hours'];
            $item['is_shortage'] = $item['assigned_hours'] < $item['required_hours'];
            $item['is_overload'] = $item['assigned_hours'] > $item['required_hours'];
            $item['progress_percent'] = $item['required_hours'] > 0
                ? min(100, (int) round(($item['assigned_hours'] / $item['required_hours']) * 100))
                : 0;

            $colorKey = $item['color_hex'];
            $summaryByColor[$colorKey][] = $item;

            $gradeNum = $item['grade'];
            if (! isset($summaryByGrade[$gradeNum])) {
                $gradeGroups = $groups->where('grade', $gradeNum)->pluck('name')->values()->all();
                $summaryByGrade[$gradeNum] = [
                    'grade' => $gradeNum,
                    'grade_label' => "{$gradeNum}° Grado",
                    'groups' => $gradeGroups,
                    'assigned_hours' => 0,
                    'required_hours' => 0,
                    'items' => [],
                ];
            }
            $summaryByGrade[$gradeNum]['assigned_hours'] += $item['assigned_hours'];
            $summaryByGrade[$gradeNum]['required_hours'] += $item['required_hours'];
            $summaryByGrade[$gradeNum]['items'][] = $item;
        }
        ksort($summaryByGrade);

        return [
            'period' => $period,
            'groups' => $groups,
            'days' => $days,
            'timeBlocks' => $timeBlocks,
            'globalBlocksMap' => $globalBlocksMap,
            'cellsMap' => $cellsMap,
            'assignments' => $assignments,
            'assignedCountByAssignment' => $assignedCountByAssignment,
            'assignedCountByAssignmentGroup' => $assignedCountByAssignmentGroup,
            'targetHoursByAssignmentGroup' => $targetHoursByAssignmentGroup,
            'summaryByColor' => $summaryByColor,
            'summaryByGrade' => $summaryByGrade,
            'totalRequiredHours' => $totalRequired,
            'totalAssignedHours' => $totalAssigned,
            'hasShortages' => $totalAssigned < $totalRequired,
        ];
    }

    /**
     * Genera un archivo Excel (.xlsx) con celdas combinadas y colores de asignaturas/bloques globales.
     */
    public function exportExcel(Period $period): string
    {
        $data = $this->buildMatrixData($period);
        $groups = $data['groups'];
        $days = $data['days'];
        $timeBlocks = $data['timeBlocks'];
        $globalBlocksMap = $data['globalBlocksMap'];
        $cellsMap = $data['cellsMap'];
        $groupCount = max(1, $groups->count());

        $border = new Border(
            new BorderPart(Border::TOP, Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::RIGHT, Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::BOTTOM, Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID),
            new BorderPart(Border::LEFT, Color::BLACK, Border::WIDTH_THIN, Border::STYLE_SOLID),
        );

        $headerStyle = (new Style())
            ->setFontBold()
            ->setFontSize(10)
            ->setFontColor(Color::BLACK)
            ->setBackgroundColor('E5E7EB')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($border);

        $subHeaderStyle = (new Style())
            ->setFontBold()
            ->setFontSize(9)
            ->setFontColor(Color::BLACK)
            ->setBackgroundColor('F3F4F6')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($border);

        $timeStyle = (new Style())
            ->setFontBold()
            ->setFontSize(9)
            ->setFontColor(Color::BLACK)
            ->setBackgroundColor('F9FAFB')
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($border);

        $emptyCellStyle = (new Style())
            ->setFontSize(8)
            ->setBackgroundColor(Color::WHITE)
            ->setCellAlignment(CellAlignment::CENTER)
            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
            ->setBorder($border);

        $options = new Options();

        // Configurar merges de Fila 1 (Días) y Filas de Bloques Globales
        if ($groups->isNotEmpty()) {
            $colOffset = 1;
            foreach ($days as $_dayNum => $_dayLabel) {
                if ($groupCount > 1) {
                    $options->mergeCells($colOffset, 1, $colOffset + $groupCount - 1, 1);
                }
                $colOffset += $groupCount;
            }

            foreach ($timeBlocks as $rowIdx => $tb) {
                $excelRow = $rowIdx + 3; // Fila 1: Días, Fila 2: Grupos
                $colOffset = 1;
                foreach ($days as $dayNum => $_dayLabel) {
                    if (isset($globalBlocksMap[$dayNum][$tb]) && $groupCount > 1) {
                        $options->mergeCells($colOffset, $excelRow, $colOffset + $groupCount - 1, $excelRow);
                    }
                    $colOffset += $groupCount;
                }
            }
        }

        $tmpFile = tempnam(sys_get_temp_dir(), 'horario_') . '.xlsx';
        $writer = new Writer($options);
        $writer->openToFile($tmpFile);

        // Fila 1: Encabezado de Días
        $row1Cells = [Cell::fromValue('HORARIO ' . $period->name, $headerStyle)];
        foreach ($days as $dayLabel) {
            $row1Cells[] = Cell::fromValue($dayLabel, $headerStyle);
            for ($i = 1; $i < $groupCount; $i++) {
                $row1Cells[] = Cell::fromValue('', $headerStyle);
            }
        }
        $writer->addRow(new Row($row1Cells));

        // Fila 2: HORA + Grupos por cada día
        $row2Cells = [Cell::fromValue('HORA', $subHeaderStyle)];
        foreach ($days as $_) {
            if ($groups->isEmpty()) {
                $row2Cells[] = Cell::fromValue('-', $subHeaderStyle);
            } else {
                foreach ($groups as $group) {
                    $row2Cells[] = Cell::fromValue($group->name, $subHeaderStyle);
                }
            }
        }
        $writer->addRow(new Row($row2Cells));

        // Filas de Bloques Horarios
        foreach ($timeBlocks as $tb) {
            $cells = [Cell::fromValue($this->formatCompactBlock($tb), $timeStyle)];

            foreach ($days as $dayNum => $_dayLabel) {
                /** @var GlobalBlock|null $gb */
                $gb = $globalBlocksMap[$dayNum][$tb] ?? null;

                if ($gb !== null) {
                    $gbHex = $this->normalizeHex($gb->color_hex ?: '#FFFF00');
                    $gbStyle = (new Style())
                        ->setFontBold()
                        ->setFontSize(9)
                        ->setFontColor(self::isDarkHex($gbHex) ? Color::WHITE : Color::BLACK)
                        ->setBackgroundColor($gbHex)
                        ->setCellAlignment(CellAlignment::CENTER)
                        ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
                        ->setBorder($border);

                    $cells[] = Cell::fromValue($gb->name, $gbStyle);
                    for ($i = 1; $i < $groupCount; $i++) {
                        $cells[] = Cell::fromValue('', $gbStyle);
                    }
                    continue;
                }

                if ($groups->isEmpty()) {
                    $cells[] = Cell::fromValue('', $emptyCellStyle);
                    continue;
                }

                foreach ($groups as $group) {
                    /** @var ScheduleSlot|null $slot */
                    $slot = $cellsMap[$group->id][$dayNum][$tb] ?? null;
                    if ($slot !== null && $slot->assignment !== null) {
                        $subject = $slot->assignment->subject;
                        $hex = $this->normalizeHex($subject->color_hex ?: '#FDE9D9');
                        $cellStyle = (new Style())
                            ->setFontBold()
                            ->setFontSize(8)
                            ->setFontColor(self::isDarkHex($hex) ? Color::WHITE : Color::BLACK)
                            ->setBackgroundColor($hex)
                            ->setShouldWrapText(true)
                            ->setCellAlignment(CellAlignment::CENTER)
                            ->setCellVerticalAlignment(CellVerticalAlignment::CENTER)
                            ->setBorder($border);

                        $cells[] = Cell::fromValue($subject->code, $cellStyle);
                    } else {
                        $cells[] = Cell::fromValue('', $emptyCellStyle);
                    }
                }
            }

            $writer->addRow(new Row($cells));
        }

        // Fila vacía y Resumen de Horas por bloque de color
        $writer->addRow(new Row([Cell::fromValue('')]));
        $writer->addRow(new Row([
            Cell::fromValue('RESUMEN DE HORAS ASIGNADAS / REQUERIDAS', $headerStyle),
        ]));

        foreach ($data['summaryByColor'] as $colorHex => $items) {
            $hex = $this->normalizeHex($colorHex);
            $textColor = self::isDarkHex($hex) ? Color::WHITE : Color::BLACK;

            foreach ($items as $item) {
                $bgHex = $item['is_missing'] ? 'FEE2E2' : $hex;
                $fgColor = $item['is_missing'] ? Color::DARK_RED : $textColor;

                $summaryStyle = (new Style())
                    ->setFontBold()
                    ->setFontSize(9)
                    ->setFontColor($fgColor)
                    ->setBackgroundColor($bgHex)
                    ->setBorder($border);

                $writer->addRow(new Row([
                    Cell::fromValue($item['code'], $summaryStyle),
                    Cell::fromValue($item['name'], $summaryStyle),
                    Cell::fromValue($item['grade_label'], $summaryStyle),
                    Cell::fromValue($item['teacher_name'], $summaryStyle),
                    Cell::fromValue("{$item['assigned_hours']} / {$item['required_hours']}", $summaryStyle),
                ]));
            }
        }

        $writer->close();

        return $tmpFile;
    }

    /**
     * Genera el documento PDF horizontal listo para descargar/imprimir.
     */
    public function exportPdf(Period $period): DomPdfInstance
    {
        $data = $this->buildMatrixData($period);

        return Pdf::loadView('exports.general-schedule-pdf', $data)
            ->setPaper('letter', 'landscape');
    }

    public static function formatCompactBlock(string $timeBlock): string
    {
        [$start, $end] = explode('-', $timeBlock);

        return ltrim($start, '0') . '-' . ltrim($end, '0');
    }

    public static function isDarkHex(string $hex): bool
    {
        $clean = ltrim(trim($hex), '#');
        if (strlen($clean) !== 6) {
            return false;
        }

        $r = hexdec(substr($clean, 0, 2));
        $g = hexdec(substr($clean, 2, 2));
        $b = hexdec(substr($clean, 4, 2));

        $luminance = (0.299 * $r + 0.587 * $g + 0.114 * $b) / 255;

        return $luminance < 0.55;
    }

    private function normalizeHex(string $hex): string
    {
        $clean = strtoupper(ltrim(trim($hex), '#'));

        return preg_match('/^[0-9A-F]{6}$/', $clean) ? $clean : 'FDE9D9';
    }
}
