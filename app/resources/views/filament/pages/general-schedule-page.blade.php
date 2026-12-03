<x-filament-panels::page>
    <style>
        .cb-wrap {
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
        }
        .cb-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            padding: 1rem 1.25rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
        }
        .dark .cb-card {
            background: #18181b;
            border-color: #27272a;
        }
        .cb-controls-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1rem;
            align-items: end;
        }
        .cb-label {
            display: block;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            color: #4b5563;
            margin-bottom: 0.35rem;
        }
        .dark .cb-label {
            color: #d4d4d8;
        }
        .cb-select {
            width: 100%;
            border: 1px solid #d1d5db;
            border-radius: 0.5rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.875rem;
            background: #ffffff;
            color: #111827;
        }
        .dark .cb-select {
            background: #27272a;
            border-color: #3f3f46;
            color: #f4f4f5;
        }
        .cb-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
        }
        .cb-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.65rem;
            border-radius: 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            background: #f3f4f6;
            color: #1f2937;
            border: 1px solid #e5e7eb;
        }
        .dark .cb-badge {
            background: #27272a;
            color: #e4e4e7;
            border-color: #3f3f46;
        }
        .cb-badge-ok {
            background: #dcfce7;
            color: #166534;
            border-color: #86efac;
        }
        .dark .cb-badge-ok {
            background: rgba(22, 101, 52, 0.35);
            color: #86efac;
            border-color: rgba(34, 197, 94, 0.4);
        }
        .cb-badge-warn {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }
        .dark .cb-badge-warn {
            background: rgba(153, 27, 27, 0.38);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.45);
        }
        .cb-muted {
            color: #6b7280;
        }
        .dark .cb-muted {
            color: #a1a1aa;
        }
        .cb-section-title {
            color: #111827;
        }
        .dark .cb-section-title {
            color: #f4f4f5;
        }
        .cb-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            border-bottom: 1px solid #e5e7eb;
            padding-bottom: 0.75rem;
            margin-bottom: 1rem;
            justify-content: space-between;
            align-items: center;
        }
        .dark .cb-tabs {
            border-color: #27272a;
        }
        .cb-tab-group {
            display: flex;
            flex-wrap: wrap;
            gap: 0.45rem;
        }
        .cb-tab {
            padding: 0.45rem 0.9rem;
            border-radius: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            border: 1px solid #d1d5db;
            background: #f9fafb;
            color: #374151;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .cb-tab:hover {
            background: #f3f4f6;
        }
        .dark .cb-tab {
            background: #27272a;
            border-color: #3f3f46;
            color: #e4e4e7;
        }
        .dark .cb-tab:hover {
            background: #3f3f46;
        }
        .cb-tab-active,
        .dark .cb-tab-active {
            background: #d97706;
            border-color: #b45309;
            color: #ffffff;
        }
        .cb-tab-active:hover,
        .dark .cb-tab-active:hover {
            background: #b45309;
        }
        .cb-scroll-x {
            width: 100%;
            overflow-x: auto;
            border: 1px solid #9ca3af;
            border-radius: 0.5rem;
        }
        .dark .cb-scroll-x {
            border-color: #3f3f46;
        }
        .cb-matrix-table {
            width: 100%;
            border-collapse: collapse;
            text-align: center;
            font-size: 0.72rem;
            line-height: 1.2;
        }
        .cb-matrix-table th,
        .cb-matrix-table td {
            border: 1px solid #9ca3af;
            padding: 0.4rem 0.35rem;
            vertical-align: middle;
        }
        .dark .cb-matrix-table th,
        .dark .cb-matrix-table td {
            border-color: #3f3f46;
        }
        .cb-matrix-table th.cb-day-th {
            background: #e5e7eb;
            color: #111827;
            font-weight: 800;
            font-size: 0.78rem;
            letter-spacing: 0.04em;
        }
        .dark .cb-matrix-table th.cb-day-th {
            background: #27272a;
            color: #f4f4f5;
        }
        .cb-matrix-table th.cb-group-th {
            background: #f3f4f6;
            color: #1f2937;
            font-weight: 700;
            min-width: 74px;
        }
        .dark .cb-matrix-table th.cb-group-th {
            background: #1f2937;
            color: #e4e4e7;
        }
        .cb-matrix-table .cb-sticky-col {
            position: sticky;
            left: 0;
            z-index: 10;
            background: #f9fafb;
            color: #111827;
            font-weight: 700;
            min-width: 82px;
            white-space: nowrap;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.06);
        }
        .dark .cb-matrix-table .cb-sticky-col {
            background: #18181b;
            color: #f4f4f5;
            box-shadow: 2px 0 4px rgba(0, 0, 0, 0.35);
        }
        .cb-cell-btn {
            cursor: pointer;
            transition: filter 0.12s ease;
        }
        .cb-cell-btn:hover {
            filter: brightness(0.94);
        }
        .cb-cell-empty {
            background: #ffffff;
            color: #9ca3af;
            cursor: pointer;
        }
        .cb-cell-empty:hover {
            background: #fef3c7;
            color: #b45309;
        }
        .dark .cb-cell-empty {
            background: #18181b;
            color: #a1a1aa;
        }
        .dark .cb-cell-empty:hover {
            background: rgba(217, 119, 6, 0.22);
            color: #fcd34d;
        }
        .cb-global-cell {
            font-weight: 800;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            padding: 0.6rem 0.5rem !important;
        }
        .cb-dimmed {
            opacity: 0.28;
        }
        .cb-highlighted {
            outline: 2px solid #b45309;
            outline-offset: -2px;
        }
        .cb-summary-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1rem;
            align-items: start;
        }
        .cb-grade-card {
            background: #ffffff;
            border: 1px solid #e5e7eb;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }
        .dark .cb-grade-card {
            background: #18181b;
            border-color: #27272a;
        }
        .cb-grade-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 0.9rem;
            background: #f8fafc;
            border-bottom: 1px solid #e5e7eb;
        }
        .dark .cb-grade-header {
            background: #27272a;
            border-color: #3f3f46;
        }
        .cb-grade-title {
            font-size: 0.88rem;
            font-weight: 800;
            color: #0f172a;
        }
        .dark .cb-grade-title {
            color: #f4f4f5;
        }
        .cb-grade-groups {
            font-size: 0.72rem;
            color: #64748b;
            font-weight: 600;
            margin-top: 0.1rem;
        }
        .dark .cb-grade-groups {
            color: #a1a1aa;
        }
        .cb-grade-list {
            display: flex;
            flex-direction: column;
        }
        .cb-load-item {
            display: flex;
            flex-direction: column;
            gap: 0.35rem;
            padding: 0.65rem 0.85rem;
            border-bottom: 1px solid #f1f5f9;
            border-left-width: 6px;
            border-left-style: solid;
            transition: background 0.12s ease;
        }
        .cb-load-item:last-child {
            border-bottom: none;
        }
        .cb-load-item:hover {
            background: #f8fafc;
        }
        .dark .cb-load-item {
            border-bottom-color: #27272a;
        }
        .dark .cb-load-item:hover {
            background: #27272a;
        }
        .cb-load-item.is-mismatch {
            background: #fef2f2;
        }
        .dark .cb-load-item.is-mismatch {
            background: rgba(127, 29, 29, 0.28);
        }
        .cb-load-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 0.5rem;
        }
        .cb-load-code {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            font-size: 0.78rem;
            font-weight: 800;
            color: #111827;
        }
        .dark .cb-load-code {
            color: #f4f4f5;
        }
        .cb-load-swatch {
            width: 0.7rem;
            height: 0.7rem;
            border-radius: 0.2rem;
            border: 1px solid rgba(0, 0, 0, 0.25);
            flex-shrink: 0;
        }
        .dark .cb-load-swatch {
            border-color: rgba(255, 255, 255, 0.35);
        }
        .cb-load-name {
            font-size: 0.72rem;
            color: #6b7280;
            font-weight: 500;
        }
        .dark .cb-load-name {
            color: #d4d4d8;
        }
        .cb-load-teacher {
            font-size: 0.72rem;
            color: #4b5563;
            display: flex;
            align-items: center;
            gap: 0.3rem;
        }
        .dark .cb-load-teacher {
            color: #a1a1aa;
        }
        .cb-hours-pill {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
            font-size: 0.73rem;
            font-weight: 800;
            padding: 0.18rem 0.5rem;
            border-radius: 9999px;
            flex-shrink: 0;
            border: 1px solid transparent;
        }
        .cb-hours-pill.is-ok {
            background: #dcfce7;
            color: #166534;
            border-color: #86efac;
        }
        .dark .cb-hours-pill.is-ok {
            background: rgba(22, 101, 52, 0.35);
            color: #86efac;
            border-color: rgba(34, 197, 94, 0.4);
        }
        .cb-hours-pill.is-warn {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }
        .dark .cb-hours-pill.is-warn {
            background: rgba(153, 27, 27, 0.38);
            color: #fca5a5;
            border-color: rgba(239, 68, 68, 0.45);
        }
        .cb-progress-track {
            width: 100%;
            height: 4px;
            background: #e5e7eb;
            border-radius: 9999px;
            overflow: hidden;
        }
        .dark .cb-progress-track {
            background: #3f3f46;
        }
        .cb-progress-fill {
            height: 100%;
            border-radius: 9999px;
            transition: width 0.25s ease;
        }
        /* FullCalendar ajustes visuales (claro y oscuro) */
        .cb-fc-container {
            min-height: 540px;
        }
        .fc {
            --fc-border-color: #e5e7eb;
            --fc-page-bg-color: #ffffff;
            --fc-neutral-bg-color: #f8fafc;
            --fc-neutral-text-color: #334155;
            --fc-today-bg-color: transparent;
        }
        .dark .fc {
            --fc-border-color: #3f3f46;
            --fc-page-bg-color: #18181b;
            --fc-neutral-bg-color: #27272a;
            --fc-neutral-text-color: #e4e4e7;
            --fc-today-bg-color: transparent;
        }
        .fc .fc-timegrid-slot {
            height: 3.4rem;
        }
        .fc .fc-col-header-cell,
        .fc .fc-timegrid-axis {
            background-color: #f8fafc;
        }
        .dark .fc .fc-col-header,
        .dark .fc .fc-col-header-cell,
        .dark .fc .fc-timegrid-axis,
        .dark .fc .fc-scrollgrid-section-header > th,
        .dark .fc .fc-scrollgrid-section-header > td,
        .dark .fc .fc-scrollgrid-section-sticky > *,
        .dark .fc .fc-scrollgrid-sync-inner,
        .dark .fc thead,
        .dark .fc thead th,
        .dark .fc thead td {
            background-color: #27272a !important;
        }
        .fc .fc-col-header-cell-cushion {
            font-weight: 800;
            text-transform: uppercase;
            font-size: 0.8rem;
            padding: 0.5rem 0;
            color: #0f172a;
        }
        .dark .fc .fc-col-header-cell-cushion,
        .dark .fc .fc-timegrid-slot-label-cushion,
        .dark .fc .fc-timegrid-axis-cushion {
            color: #f4f4f5 !important;
        }
        .dark .fc .fc-timegrid-slot-minor,
        .dark .fc .fc-timegrid-slot-lane {
            background-color: #18181b;
        }
        .dark .fc .fc-timegrid-slot-lane:hover {
            background-color: rgba(255, 255, 255, 0.03);
        }
        .fc-event {
            cursor: pointer;
            border-width: 1px !important;
            padding: 2px 4px !important;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        }
        /* Modal */
        .cb-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 35;
            background: rgba(15, 23, 42, 0.58);
            backdrop-filter: blur(2px);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .cb-modal {
            width: 100%;
            max-width: 34rem;
            background: #ffffff;
            border-radius: 0.75rem;
            border: 1px solid #e5e7eb;
            padding: 1.25rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.25);
        }
        .dark .cb-modal {
            background: #18181b;
            border-color: #3f3f46;
            color: #f4f4f5;
        }
        .cb-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 0.9rem;
            border-radius: 0.5rem;
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
            border: 1px solid transparent;
        }
        .cb-btn-amber {
            background: #d97706;
            color: #ffffff;
        }
        .cb-btn-sky {
            background: #0284c7;
            color: #ffffff;
        }
        .cb-btn-ghost {
            background: #f3f4f6;
            color: #374151;
            border-color: #d1d5db;
        }
        .dark .cb-btn-ghost {
            background: #27272a;
            color: #e4e4e7;
            border-color: #3f3f46;
        }
        .dark .cb-btn-ghost:hover {
            background: #3f3f46;
        }
        .cb-modal-box {
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 0.85rem;
        }
        .dark .cb-modal-box {
            border-color: #3f3f46;
            background: rgba(39, 39, 42, 0.45);
        }
        .cb-alert-err {
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
            border: 1px solid #f59e0b;
            border-left: 5px solid #d97706;
            color: #78350f;
            padding: 0.85rem 1rem;
            border-radius: 0.65rem;
            font-size: 0.82rem;
            margin-bottom: 1rem;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.14);
            animation: cbSlideIn 0.25s ease-out;
        }
        .dark .cb-alert-err {
            background: linear-gradient(135deg, rgba(120, 53, 15, 0.5) 0%, rgba(146, 64, 14, 0.4) 100%);
            border-color: #d97706;
            color: #fef3c7;
        }
        .cb-push-container {
            position: fixed;
            top: 1.25rem;
            right: 1.25rem;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
            max-width: 26rem;
            pointer-events: none;
        }
        .cb-push-toast {
            pointer-events: auto;
            display: flex;
            gap: 0.75rem;
            align-items: flex-start;
            background: #ffffff;
            border: 1px solid #f59e0b;
            border-left: 5px solid #d97706;
            border-radius: 0.75rem;
            padding: 0.9rem 1rem;
            box-shadow: 0 18px 30px -8px rgba(0, 0, 0, 0.25);
            color: #1f2937;
            animation: cbSlideIn 0.25s ease-out;
        }
        .dark .cb-push-toast {
            background: #18181b;
            color: #f4f4f5;
            border-color: #d97706;
        }
        .cb-push-toast-msg {
            font-size: 0.78rem;
            line-height: 1.35;
            color: #4b5563;
        }
        .dark .cb-push-toast-msg {
            color: #d4d4d8;
        }
        .cb-push-toast.is-danger {
            border-color: #ef4444;
            border-left-color: #dc2626;
        }
        @keyframes cbSlideIn {
            from {
                opacity: 0;
                transform: translateY(-10px) scale(0.98);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }
    </style>

    <div id="cb-push-container" class="cb-push-container" wire:ignore></div>

    <div class="cb-wrap">
        {{-- Barra superior de controles --}}
        <div class="cb-card">
            <div class="cb-controls-grid">
                <div>
                    <label for="period-selector" class="cb-label">Periodo Escolar</label>
                    <select id="period-selector" wire:model.live="periodId" class="cb-select">
                        @forelse ($this->periods as $p)
                            <option value="{{ $p->id }}">
                                {{ $p->name }} (Tipo {{ $p->type }}){{ $p->is_active ? ' — ACTIVO' : '' }}
                            </option>
                        @empty
                            <option value="">Sin periodos registrados</option>
                        @endforelse
                    </select>
                </div>

                @if (! empty($this->matrixData))
                    @php $m = $this->matrixData; @endphp
                    <div>
                        <label for="teacher-highlight" class="cb-label">Resaltar docente (en Sábana / Día)</label>
                        <select id="teacher-highlight" wire:model.live="highlightTeacherId" class="cb-select">
                            <option value="">Todos los docentes</option>
                            @foreach ($this->periodTeachers as $teacher)
                                <option value="{{ $teacher->id }}">{{ $teacher->full_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="cb-badges">
                        <span class="cb-badge">
                            Grupos: {{ $m['groups']->pluck('name')->implode(', ') ?: 'Ninguno' }}
                        </span>
                        <span class="cb-badge {{ $m['hasShortages'] ? 'cb-badge-warn' : 'cb-badge-ok' }}">
                            Horas: {{ $m['totalAssignedHours'] }} / {{ $m['totalRequiredHours'] }}
                        </span>
                    </div>
                @endif
            </div>
        </div>

        @if (empty($this->matrixData))
            <div class="cb-card" style="text-align: center; padding: 2rem;">
                <p class="cb-muted" style="font-size: 0.9rem;">
                    No hay un periodo escolar seleccionado todavía. Crea o activa un periodo en <strong>Periodos y Carga</strong>.
                </p>
            </div>
        @else
            @php
                $matrix = $this->matrixData;
                $groups = $matrix['groups'];
                $days = $matrix['days'];
                $timeBlocks = $matrix['timeBlocks'];
                $globalBlocksMap = $matrix['globalBlocksMap'];
                $cellsMap = $matrix['cellsMap'];
                $colCount = max(1, $groups->count());
            @endphp

            <div class="cb-card">
                {{-- Selector de Modo de Visualización --}}
                <div class="cb-tabs">
                    <div class="cb-tab-group">
                        <button
                            type="button"
                            wire:click="$set('viewMode', 'calendar')"
                            class="cb-tab {{ $viewMode === 'calendar' ? 'cb-tab-active' : '' }}"
                        >
                            📅 Vista Calendario (Interactiva)
                        </button>
                        <button
                            type="button"
                            wire:click="$set('viewMode', 'day')"
                            class="cb-tab {{ $viewMode === 'day' ? 'cb-tab-active' : '' }}"
                        >
                            📋 Vista por Día (Todos los Grupos)
                        </button>
                        <button
                            type="button"
                            wire:click="$set('viewMode', 'matrix')"
                            class="cb-tab {{ $viewMode === 'matrix' ? 'cb-tab-active' : '' }}"
                        >
                            📊 Sábana General Completa
                        </button>
                    </div>

                    <span class="cb-muted" style="font-size: 0.75rem;">
                        @if ($viewMode === 'calendar')
                            Arrastra y suelta bloques (en vista por grupo) o haz clic para editar con validación anti-empalme.
                        @else
                            Haz clic en cualquier celda para asignar, editar o intercambiar bloques.
                        @endif
                    </span>
                </div>

                {{-- MODO 1: VISTA CALENDARIO (FullCalendar v6) --}}
                @if ($viewMode === 'calendar')
                    <div class="cb-controls-grid" style="margin-bottom: 1rem;">
                        <div>
                            <label class="cb-label">Ver calendario por</label>
                            <select wire:model.live="calendarScope" class="cb-select">
                                <option value="group">Grupo (Permite arrastrar y editar)</option>
                                <option value="teacher">Docente (Carga semanal en todos los grupos)</option>
                            </select>
                        </div>

                        @if ($calendarScope === 'group')
                            <div>
                                <label class="cb-label">Grupo</label>
                                <select wire:model.live="selectedGroupId" class="cb-select">
                                    @foreach ($groups as $g)
                                        <option value="{{ $g->id }}">Grupo {{ $g->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <div>
                                <label class="cb-label">Docente</label>
                                <select wire:model.live="selectedTeacherId" class="cb-select">
                                    @foreach ($this->periodTeachers as $t)
                                        <option value="{{ $t->id }}">{{ $t->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endif
                    </div>

                    <div
                        wire:ignore
                        id="cobach-fullcalendar"
                        class="cb-fc-container"
                        data-events='@json($this->calendarEvents)'
                        data-scope="{{ $calendarScope }}"
                        data-selected-group="{{ $selectedGroupId }}"
                    ></div>

                {{-- MODO 2: VISTA POR DÍA (CABE 100% EN PANTALLA) --}}
                @elseif ($viewMode === 'day')
                    <div class="cb-tab-group" style="margin-bottom: 1rem;">
                        @foreach ($days as $dNum => $dName)
                            <button
                                type="button"
                                wire:click="$set('selectedDay', {{ $dNum }})"
                                class="cb-tab {{ (int) $selectedDay === (int) $dNum ? 'cb-tab-active' : '' }}"
                            >
                                {{ $dName }}
                            </button>
                        @endforeach
                    </div>

                    <div class="cb-scroll-x">
                        <table class="cb-matrix-table">
                            <thead>
                                <tr>
                                    <th class="cb-day-th cb-sticky-col">HORA</th>
                                    <th class="cb-day-th" colspan="{{ $colCount }}">
                                        {{ $days[$selectedDay] ?? 'LUNES' }}
                                    </th>
                                </tr>
                                <tr>
                                    <th class="cb-group-th cb-sticky-col">BLOQUE</th>
                                    @foreach ($groups as $group)
                                        <th class="cb-group-th">{{ $group->name }}</th>
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timeBlocks as $tb)
                                    <tr>
                                        <td class="cb-sticky-col">
                                            {{ \App\Services\ScheduleExportService::formatCompactBlock($tb) }}
                                        </td>
                                        @php $globalBlock = $globalBlocksMap[$selectedDay][$tb] ?? null; @endphp

                                        @if ($globalBlock)
                                            @php
                                                $gbBg = $globalBlock->color_hex ?: '#FFFF00';
                                                $gbFg = \App\Services\ScheduleExportService::isDarkHex($gbBg) ? '#FFFFFF' : '#111827';
                                            @endphp
                                            <td colspan="{{ $colCount }}" class="cb-global-cell" style="background-color: {{ $gbBg }}; color: {{ $gbFg }};">
                                                {{ $globalBlock->name }}
                                            </td>
                                        @else
                                            @foreach ($groups as $group)
                                                @php
                                                    $slot = $cellsMap[$group->id][$selectedDay][$tb] ?? null;
                                                    $assignment = $slot?->assignment;
                                                    $isHighlighted = $this->highlightTeacherId && $assignment && ((int) $assignment->teacher_id === (int) $this->highlightTeacherId);
                                                    $isDimmed = $this->highlightTeacherId && $assignment && ((int) $assignment->teacher_id !== (int) $this->highlightTeacherId);
                                                @endphp
                                                @if ($assignment)
                                                    @php
                                                        $bg = $assignment->subject->color_hex ?: '#FDE9D9';
                                                        $fg = \App\Services\ScheduleExportService::isDarkHex($bg) ? '#FFFFFF' : '#111827';
                                                    @endphp
                                                    <td
                                                        wire:click="openCellEditor({{ $group->id }}, {{ $selectedDay }}, '{{ $tb }}')"
                                                        style="background-color: {{ $bg }}; color: {{ $fg }};"
                                                        class="cb-cell-btn {{ $isHighlighted ? 'cb-highlighted' : '' }} {{ $isDimmed ? 'cb-dimmed' : '' }}"
                                                        title="{{ $assignment->subject->name }} — {{ $assignment->teacher->full_name }}"
                                                    >
                                                        <div style="font-weight: 800; font-size: 0.78rem;">{{ $assignment->subject->code }}</div>
                                                        <div style="font-size: 0.68rem; margin-top: 2px;">{{ $assignment->subject->name }}</div>
                                                        <div style="font-size: 0.65rem; opacity: 0.85; margin-top: 2px;">{{ $assignment->teacher->full_name }}</div>
                                                    </td>
                                                @else
                                                    <td
                                                        wire:click="openCellEditor({{ $group->id }}, {{ $selectedDay }}, '{{ $tb }}')"
                                                        class="cb-cell-empty"
                                                    >
                                                        + Asignar
                                                    </td>
                                                @endif
                                            @endforeach
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                {{-- MODO 3: SÁBANA GENERAL COMPLETA (MATRIZ EXCEL CON SCROLL HORIZONTAL LIMPIO) --}}
                @else
                    <div class="cb-scroll-x">
                        <table class="cb-matrix-table">
                            <thead>
                                <tr>
                                    <th class="cb-day-th cb-sticky-col">DÍA</th>
                                    @foreach ($days as $dayName)
                                        <th colspan="{{ $colCount }}" class="cb-day-th">{{ $dayName }}</th>
                                    @endforeach
                                </tr>
                                <tr>
                                    <th class="cb-group-th cb-sticky-col">HORA</th>
                                    @foreach ($days as $dayNum => $dayName)
                                        @forelse ($groups as $group)
                                            <th class="cb-group-th">{{ $group->name }}</th>
                                        @empty
                                            <th class="cb-group-th">-</th>
                                        @endforelse
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($timeBlocks as $tb)
                                    <tr>
                                        <td class="cb-sticky-col">
                                            {{ \App\Services\ScheduleExportService::formatCompactBlock($tb) }}
                                        </td>

                                        @foreach ($days as $dayNum => $dayName)
                                            @php $globalBlock = $globalBlocksMap[$dayNum][$tb] ?? null; @endphp

                                            @if ($globalBlock)
                                                @php
                                                    $gbBg = $globalBlock->color_hex ?: '#FFFF00';
                                                    $gbFg = \App\Services\ScheduleExportService::isDarkHex($gbBg) ? '#FFFFFF' : '#111827';
                                                @endphp
                                                <td
                                                    colspan="{{ $colCount }}"
                                                    style="background-color: {{ $gbBg }}; color: {{ $gbFg }};"
                                                    class="cb-global-cell"
                                                >
                                                    {{ $globalBlock->name }}
                                                </td>
                                            @else
                                                @forelse ($groups as $group)
                                                    @php
                                                        $slot = $cellsMap[$group->id][$dayNum][$tb] ?? null;
                                                        $assignment = $slot?->assignment;
                                                        $isHighlighted = $this->highlightTeacherId && $assignment && ((int) $assignment->teacher_id === (int) $this->highlightTeacherId);
                                                        $isDimmed = $this->highlightTeacherId && $assignment && ((int) $assignment->teacher_id !== (int) $this->highlightTeacherId);
                                                    @endphp

                                                    @if ($assignment)
                                                        @php
                                                            $bg = $assignment->subject->color_hex ?: '#FDE9D9';
                                                            $fg = \App\Services\ScheduleExportService::isDarkHex($bg) ? '#FFFFFF' : '#111827';
                                                        @endphp
                                                        <td
                                                            wire:click="openCellEditor({{ $group->id }}, {{ $dayNum }}, '{{ $tb }}')"
                                                            style="background-color: {{ $bg }}; color: {{ $fg }};"
                                                            class="cb-cell-btn {{ $isHighlighted ? 'cb-highlighted' : '' }} {{ $isDimmed ? 'cb-dimmed' : '' }}"
                                                            title="{{ $assignment->subject->code }} — {{ $assignment->subject->name }} | Docente: {{ $assignment->teacher->full_name }}"
                                                        >
                                                            <div style="font-weight: 800;">{{ $assignment->subject->code }}</div>
                                                            <div style="font-size: 0.62rem; opacity: 0.82;">{{ $assignment->teacher->last_name }}</div>
                                                        </td>
                                                    @else
                                                        <td
                                                            wire:click="openCellEditor({{ $group->id }}, {{ $dayNum }}, '{{ $tb }}')"
                                                            class="cb-cell-empty"
                                                            title="Celda libre ({{ $group->name }} — {{ $dayName }} {{ $tb }})"
                                                        >
                                                            +
                                                        </td>
                                                    @endif
                                                @empty
                                                    <td>-</td>
                                                @endforelse
                                            @endif
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

            {{-- Resumen Inferior de Conteo de Horas Estructurado por Grado --}}
            <div class="cb-card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
                    <div>
                        <h3 class="cb-section-title" style="font-size: 0.92rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.04em; margin: 0;">
                            Control de Carga por Asignatura, Grado y Docente
                        </h3>
                        <p class="cb-muted" style="font-size: 0.75rem; margin: 0.15rem 0 0 0;">
                            Resumen de horas asignadas frente a las requeridas en cada grado del periodo {{ $matrix['period']->name }}.
                        </p>
                    </div>
                    <span class="cb-badge {{ $matrix['hasShortages'] ? 'cb-badge-warn' : 'cb-badge-ok' }}">
                        Total Periodo: {{ $matrix['totalAssignedHours'] }} / {{ $matrix['totalRequiredHours'] }} hrs
                    </span>
                </div>

                @if (empty($matrix['summaryByGrade']))
                    <p class="cb-muted" style="font-size: 0.8rem;">No hay asignaturas cargadas en este periodo.</p>
                @else
                    <div class="cb-summary-grid">
                        @foreach ($matrix['summaryByGrade'] as $gradeData)
                            @php
                                $gradeComplete = $gradeData['assigned_hours'] === $gradeData['required_hours'];
                            @endphp
                            <div class="cb-grade-card">
                                <div class="cb-grade-header">
                                    <div>
                                        <div class="cb-grade-title">{{ $gradeData['grade_label'] }}</div>
                                        <div class="cb-grade-groups">
                                            Grupos: {{ ! empty($gradeData['groups']) ? implode(', ', $gradeData['groups']) : 'Sin grupos' }}
                                        </div>
                                    </div>
                                    <span class="cb-hours-pill {{ $gradeComplete ? 'is-ok' : 'is-warn' }}">
                                        {{ $gradeData['assigned_hours'] }}/{{ $gradeData['required_hours'] }} hrs
                                    </span>
                                </div>

                                <div class="cb-grade-list">
                                    @foreach ($gradeData['items'] as $item)
                                        <div
                                            class="cb-load-item {{ $item['is_missing'] ? 'is-mismatch' : '' }}"
                                            style="border-left-color: {{ $item['color_hex'] }};"
                                            title="{{ $item['name'] }} ({{ $item['grade_label'] }}) — Docente: {{ $item['teacher_name'] }}"
                                        >
                                            <div class="cb-load-top">
                                                <div style="min-width: 0;">
                                                    <div class="cb-load-code">
                                                        <span class="cb-load-swatch" style="background-color: {{ $item['color_hex'] }};"></span>
                                                        <span>{{ $item['code'] }}</span>
                                                    </div>
                                                    <div class="cb-load-name">{{ $item['name'] }}</div>
                                                </div>

                                                <span class="cb-hours-pill {{ $item['is_complete'] ? 'is-ok' : 'is-warn' }}">
                                                    {{ $item['assigned_hours'] }}/{{ $item['required_hours'] }}
                                                </span>
                                            </div>

                                            <div class="cb-load-teacher">
                                                <span>👤</span>
                                                <span>{{ $item['teacher_name'] }}</span>
                                            </div>

                                            <div class="cb-progress-track">
                                                <div
                                                    class="cb-progress-fill"
                                                    style="width: {{ $item['progress_percent'] }}%; background-color: {{ $item['is_complete'] ? '#16a34a' : '#dc2626' }};"
                                                ></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        @endif
    </div>

    {{-- Modal de Edición Manual / Intercambio con Validación en Tiempo Real --}}
    @if ($showEditModal && $this->editGroup)
        <div class="cb-modal-backdrop" wire:keydown.escape="closeCellEditor">
            <div class="cb-modal">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 1rem;">
                    <div>
                        <h3 class="cb-section-title" style="font-size: 1rem; font-weight: 800; margin: 0;">Editar Celda del Horario</h3>
                        <p class="cb-muted" style="font-size: 0.8rem; margin-top: 0.25rem;">
                            Grupo <strong>{{ $this->editGroup->name }}</strong> —
                            {{ \App\Models\ScheduleSlot::DAYS[$editDay] ?? '' }} ({{ $editTimeBlock }})
                        </p>
                    </div>
                    <button type="button" wire:click="closeCellEditor" class="cb-btn cb-btn-ghost" style="padding: 0.25rem 0.55rem;">
                        ✕
                    </button>
                </div>

                @if ($editError)
                    <div class="cb-alert-err" role="alert">
                        <span style="font-size: 1.15rem; line-height: 1;">⚠️</span>
                        <div>
                            <div style="font-weight: 800; margin-bottom: 0.15rem;">No se pudo guardar el cambio</div>
                            <div>{{ $editError }}</div>
                        </div>
                    </div>
                @endif

                <div style="display: flex; flex-direction: column; gap: 1rem;">
                    <div class="cb-modal-box">
                        <label for="edit-assignment" class="cb-label">1. Asignar o cambiar materia en este bloque</label>
                        <select id="edit-assignment" wire:model="editAssignmentId" class="cb-select">
                            <option value="">-- Dejar bloque libre --</option>
                            @foreach ($this->groupAssignments as $ga)
                                @php
                                    $placed = $this->matrixData['assignedCountByAssignment'][$ga->id] ?? 0;
                                    $target = (int) $ga->weekly_hours;
                                    $isFull = $placed >= $target && ((int) $editAssignmentId !== (int) $ga->id);
                                @endphp
                                <option value="{{ $ga->id }}">
                                    {{ $ga->subject->code }} - {{ $ga->subject->name }} ({{ $ga->teacher->full_name }}) [{{ $placed }}/{{ $target }}h]{{ $isFull ? ' — Sin horas disponibles' : '' }}
                                </option>
                            @endforeach
                        </select>

                        <div style="display: flex; justify-content: flex-end; margin-top: 0.75rem;">
                            <button type="button" wire:click="saveCellAssignment" class="cb-btn cb-btn-amber">
                                Guardar materia
                            </button>
                        </div>
                    </div>

                    @if ($editAssignmentId)
                        <div class="cb-modal-box">
                            <label for="swap-target" class="cb-label">2. Mover o intercambiar con otro bloque de {{ $this->editGroup->name }}</label>
                            <select id="swap-target" wire:model="swapTarget" class="cb-select">
                                <option value="">Selecciona celda destino...</option>
                                @foreach (\App\Models\ScheduleSlot::DAYS as $dNum => $dName)
                                    @foreach (\App\Models\ScheduleSlot::TIME_BLOCKS as $tbOpt)
                                        @if (! ($dNum === $editDay && $tbOpt === $editTimeBlock) && ! isset($this->matrixData['globalBlocksMap'][$dNum][$tbOpt]))
                                            @php
                                                $targetSlot = $this->matrixData['cellsMap'][$editGroupId][$dNum][$tbOpt] ?? null;
                                                $targetLabel = $targetSlot?->assignment
                                                    ? $targetSlot->assignment->subject->code . ' (' . $targetSlot->assignment->teacher->last_name . ')'
                                                    : 'Libre';
                                            @endphp
                                            <option value="{{ $dNum }}|{{ $tbOpt }}">
                                                {{ $dName }} {{ $tbOpt }} — {{ $targetLabel }}
                                            </option>
                                        @endif
                                    @endforeach
                                @endforeach
                            </select>

                            <div style="display: flex; justify-content: flex-end; margin-top: 0.75rem;">
                                <button type="button" wire:click="executeCellSwap" class="cb-btn cb-btn-sky">
                                    Mover / Intercambiar
                                </button>
                            </div>
                        </div>
                    @endif
                </div>

                <div style="display: flex; justify-content: flex-end; margin-top: 1rem;">
                    <button type="button" wire:click="closeCellEditor" class="cb-btn cb-btn-ghost">Cerrar</button>
                </div>
            </div>
        </div>
    @endif

    @assets
        <script src="/vendor/fullcalendar/index.global.min.js"></script>
        <script src="/vendor/fullcalendar/es.global.min.js"></script>
    @endassets

    @script
        <script>
            const dateToDayMap = {
                '2026-12-07': 1,
                '2026-12-08': 2,
                '2026-12-09': 3,
                '2026-12-10': 4,
                '2026-12-11': 5,
            };

            const dayNamesShort = {
                1: 'LUNES',
                2: 'MARTES',
                3: 'MIÉRCOLES',
                4: 'JUEVES',
                5: 'VIERNES',
            };

            let fcInstance = null;

            function formatHourBlock(dateObj) {
                const pad = (n) => String(n).padStart(2, '0');
                const start = `${pad(dateObj.getHours())}:00`;
                const end = `${pad(dateObj.getHours() + 1)}:00`;
                return `${start}-${end}`;
            }

            function toIsoDate(dateObj) {
                const pad = (n) => String(n).padStart(2, '0');
                return `${dateObj.getFullYear()}-${pad(dateObj.getMonth() + 1)}-${pad(dateObj.getDate())}`;
            }

            function initOrRenderCalendar(eventsOverride = null) {
                const el = document.getElementById('cobach-fullcalendar');
                if (!el || typeof FullCalendar === 'undefined') {
                    return;
                }

                const events = eventsOverride ?? JSON.parse(el.dataset.events || '[]');

                if (fcInstance) {
                    fcInstance.removeAllEvents();
                    fcInstance.addEventSource(events);
                    fcInstance.render();
                    return;
                }

                fcInstance = new FullCalendar.Calendar(el, {
                    locale: 'es',
                    initialView: 'timeGridWeek',
                    initialDate: '2026-12-07',
                    headerToolbar: false,
                    weekends: false,
                    allDaySlot: false,
                    slotMinTime: '08:00:00',
                    slotMaxTime: '16:00:00',
                    slotDuration: '01:00:00',
                    slotLabelInterval: '01:00:00',
                    slotLabelFormat: { hour: '2-digit', minute: '2-digit', hour12: false },
                    height: 'auto',
                    editable: true,
                    eventDurationEditable: false,
                    eventOverlap: true,
                    dayHeaderContent: (arg) => {
                        const iso = toIsoDate(arg.date);
                        const dayNum = dateToDayMap[iso];
                        return dayNamesShort[dayNum] || arg.text;
                    },
                    events: events,
                    eventContent: (arg) => {
                        const props = arg.event.extendedProps || {};
                        const title = document.createElement('div');
                        title.style.fontWeight = '800';
                        title.style.fontSize = '0.78rem';
                        title.style.lineHeight = '1.15';
                        title.textContent = arg.event.title;

                        const sub = document.createElement('div');
                        sub.style.fontSize = '0.67rem';
                        sub.style.opacity = '0.88';
                        sub.style.whiteSpace = 'nowrap';
                        sub.style.overflow = 'hidden';
                        sub.style.textOverflow = 'ellipsis';
                        sub.textContent = props.subtitle || '';

                        return { domNodes: [title, sub] };
                    },
                    eventDidMount: (info) => {
                        const props = info.event.extendedProps || {};
                        if (props.subjectName) {
                            info.el.title = `${props.subjectName} — Docente: ${props.teacherName} (${props.groupName})`;
                        }
                    },
                    eventClick: (info) => {
                        const props = info.event.extendedProps || {};
                        if (props.isGlobal || !props.groupId) {
                            return;
                        }
                        $wire.openCellEditor(props.groupId, props.day, props.timeBlock);
                    },
                    dateClick: (info) => {
                        const scope = $wire.calendarScope;
                        const groupId = parseInt($wire.selectedGroupId || '0', 10);
                        if (scope !== 'group' || !groupId) {
                            return;
                        }
                        const dayNum = dateToDayMap[toIsoDate(info.date)];
                        const timeBlock = formatHourBlock(info.date);
                        if (dayNum) {
                            $wire.openCellEditor(groupId, dayNum, timeBlock);
                        }
                    },
                    eventDrop: async (info) => {
                        const props = info.event.extendedProps || {};
                        if (props.isGlobal || !props.groupId) {
                            info.revert();
                            return;
                        }
                        const newStart = info.event.start;
                        const targetDay = dateToDayMap[toIsoDate(newStart)];
                        const targetBlock = formatHourBlock(newStart);

                        if (!targetDay) {
                            info.revert();
                            return;
                        }

                        const ok = await $wire.handleCalendarDrop(
                            props.groupId,
                            props.day,
                            props.timeBlock,
                            targetDay,
                            targetBlock
                        );

                        if (!ok) {
                            info.revert();
                        }
                    },
                });

                fcInstance.render();
            }

            // Inicializar al cargar o cuando Livewire re-renderiza el tab calendario
            requestAnimationFrame(() => initOrRenderCalendar());

            function showPushAlert(type, title, message) {
                // 1. Notificación visual flotante tipo push en pantalla
                const container = document.getElementById('cb-push-container');
                if (container) {
                    const toast = document.createElement('div');
                    toast.className = `cb-push-toast ${type === 'danger' ? 'is-danger' : ''}`;

                    const icon = document.createElement('div');
                    icon.style.fontSize = '1.25rem';
                    icon.style.lineHeight = '1';
                    icon.textContent = type === 'danger' ? '⛔' : '⚠️';

                    const content = document.createElement('div');
                    content.style.flex = '1';

                    const h = document.createElement('div');
                    h.style.fontWeight = '800';
                    h.style.fontSize = '0.85rem';
                    h.style.marginBottom = '0.15rem';
                    h.textContent = title;

                    const p = document.createElement('div');
                    p.className = 'cb-push-toast-msg';
                    p.textContent = message;

                    const closeBtn = document.createElement('button');
                    closeBtn.type = 'button';
                    closeBtn.textContent = '✕';
                    closeBtn.style.background = 'transparent';
                    closeBtn.style.border = 'none';
                    closeBtn.style.cursor = 'pointer';
                    closeBtn.style.color = '#9ca3af';
                    closeBtn.style.fontWeight = '700';
                    closeBtn.onclick = () => toast.remove();

                    content.appendChild(h);
                    content.appendChild(p);
                    toast.appendChild(icon);
                    toast.appendChild(content);
                    toast.appendChild(closeBtn);
                    container.appendChild(toast);

                    setTimeout(() => toast.remove(), 7500);
                }

                // 2. Web Push Notification nativa del navegador (si está autorizada o se solicita)
                if (typeof window !== 'undefined' && 'Notification' in window) {
                    if (window.Notification.permission === 'granted') {
                        new window.Notification(title, { body: message });
                    } else if (window.Notification.permission === 'default') {
                        window.Notification.requestPermission().then((perm) => {
                            if (perm === 'granted') {
                                new window.Notification(title, { body: message });
                            }
                        });
                    }
                }
            }

            $wire.on('schedule-alert', ({ type, title, message }) => {
                showPushAlert(type || 'warning', title || 'Aviso de horario', message || '');
            });

            $wire.on('calendar-events-updated', ({ events, scope }) => {
                setTimeout(() => {
                    const el = document.getElementById('cobach-fullcalendar');
                    if (!el) {
                        return;
                    }
                    el.dataset.scope = scope;
                    el.dataset.events = JSON.stringify(events);
                    if (fcInstance && (!document.body.contains(fcInstance.el) || fcInstance.el !== el)) {
                        fcInstance.destroy();
                        fcInstance = null;
                    }
                    initOrRenderCalendar(events);
                }, 25);
            });

            document.addEventListener('livewire:navigated', () => {
                if (fcInstance) {
                    fcInstance.destroy();
                    fcInstance = null;
                }
                requestAnimationFrame(() => initOrRenderCalendar());
            });
        </script>
    @endscript
</x-filament-panels::page>
