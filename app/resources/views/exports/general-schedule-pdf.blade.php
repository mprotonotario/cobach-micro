<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Horario General - {{ $period->name }}</title>
    <style>
        @page {
            margin: 14px 16px;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 7.5px;
            color: #111827;
            margin: 0;
        }
        .header {
            text-align: center;
            margin-bottom: 6px;
        }
        .header h1 {
            font-size: 11px;
            margin: 0 0 2px 0;
            text-transform: uppercase;
        }
        .header p {
            font-size: 8px;
            margin: 0;
            color: #4b5563;
        }
        table.matrix {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 10px;
        }
        table.matrix th,
        table.matrix td {
            border: 1px solid #374151;
            text-align: center;
            vertical-align: middle;
            padding: 3px 2px;
            word-wrap: break-word;
            line-height: 1.15;
        }
        table.matrix th.day-header {
            background-color: #e5e7eb;
            font-weight: bold;
            font-size: 8px;
        }
        table.matrix th.sub-header {
            background-color: #f3f4f6;
            font-weight: bold;
            font-size: 7px;
        }
        table.matrix td.time-col {
            background-color: #f9fafb;
            font-weight: bold;
            width: 52px;
            font-size: 7px;
        }
        .global-cell {
            font-weight: bold;
            font-size: 8px;
            letter-spacing: 0.4px;
        }
        .subject-code {
            font-weight: bold;
            font-size: 7px;
        }
        .summary-title {
            font-size: 8.5px;
            font-weight: bold;
            margin: 6px 0 4px 0;
            text-transform: uppercase;
        }
        .summary-grid {
            width: 100%;
            border-collapse: collapse;
        }
        .summary-grid td.summary-col {
            vertical-align: top;
            padding-right: 6px;
        }
        table.summary-box {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 4px;
        }
        table.summary-box td {
            border: 1px solid #6b7280;
            padding: 2px 4px;
            font-size: 7px;
        }
        .missing-row {
            background-color: #fee2e2 !important;
            color: #991b1b !important;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Horario General — Periodo {{ $period->name }} (Tipo {{ $period->type }})</h1>
        <p>Grupos: {{ $groups->pluck('name')->implode(', ') }} | Total horas asignadas: {{ $totalAssignedHours }} / {{ $totalRequiredHours }}</p>
    </div>

    <table class="matrix">
        <thead>
            <tr>
                <th class="day-header" style="width: 52px;">HORA</th>
                @foreach ($days as $dayName)
                    <th class="day-header" colspan="{{ max(1, $groups->count()) }}">{{ $dayName }}</th>
                @endforeach
            </tr>
            <tr>
                <th class="sub-header">BLOQUE</th>
                @foreach ($days as $dayNum => $dayName)
                    @forelse ($groups as $group)
                        <th class="sub-header">{{ $group->name }}</th>
                    @empty
                        <th class="sub-header">-</th>
                    @endforelse
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($timeBlocks as $tb)
                <tr>
                    <td class="time-col">{{ \App\Services\ScheduleExportService::formatCompactBlock($tb) }}</td>
                    @foreach ($days as $dayNum => $dayName)
                        @php
                            $globalBlock = $globalBlocksMap[$dayNum][$tb] ?? null;
                        @endphp

                        @if ($globalBlock)
                            @php
                                $gbColor = $globalBlock->color_hex ?: '#FFFF00';
                                $gbText = \App\Services\ScheduleExportService::isDarkHex($gbColor) ? '#FFFFFF' : '#111827';
                            @endphp
                            <td class="global-cell" colspan="{{ max(1, $groups->count()) }}" style="background-color: {{ $gbColor }}; color: {{ $gbText }};">
                                {{ $globalBlock->name }}
                            </td>
                        @else
                            @forelse ($groups as $group)
                                @php
                                    $slot = $cellsMap[$group->id][$dayNum][$tb] ?? null;
                                    $assignment = $slot?->assignment;
                                @endphp
                                @if ($assignment)
                                    @php
                                        $bg = $assignment->subject->color_hex ?: '#FDE9D9';
                                        $fg = \App\Services\ScheduleExportService::isDarkHex($bg) ? '#FFFFFF' : '#111827';
                                    @endphp
                                    <td class="subject-code" style="background-color: {{ $bg }}; color: {{ $fg }};">
                                        {{ $assignment->subject->code }}
                                    </td>
                                @else
                                    <td></td>
                                @endif
                            @empty
                                <td></td>
                            @endforelse
                        @endif
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary-title">Control de Carga por Asignatura (Horas Asignadas / Requeridas)</div>
    <table class="summary-grid">
        <tr>
            @foreach ($summaryByColor as $colorHex => $items)
                @php
                    $fg = \App\Services\ScheduleExportService::isDarkHex($colorHex) ? '#FFFFFF' : '#111827';
                @endphp
                <td class="summary-col">
                    <table class="summary-box">
                        @foreach ($items as $item)
                            <tr class="{{ $item['is_missing'] ? 'missing-row' : '' }}" style="{{ $item['is_missing'] ? '' : "background-color: {$colorHex}; color: {$fg};" }}">
                                <td>
                                    <strong>{{ $item['code'] }}</strong> ({{ $item['grade'] }}°)<br>
                                    <span style="font-size: 6px;">{{ $item['teacher_name'] }}</span>
                                </td>
                                <td style="text-align: right;">{{ $item['assigned_hours'] }}/{{ $item['required_hours'] }}</td>
                            </tr>
                        @endforeach
                    </table>
                </td>
            @endforeach
        </tr>
    </table>
</body>
</html>
