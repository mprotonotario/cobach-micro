<?php

namespace App\Filament\Resources\PeriodSubjectAssignments\Schemas;

use App\Models\Group;
use App\Models\Period;
use App\Models\PeriodSubjectAssignment;
use App\Models\Subject;
use App\Models\Teacher;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class PeriodSubjectAssignmentForm
{
    public static function configure(Schema $schema): Schema
    {
        $defaultPeriodId = Period::query()->where('is_active', true)->value('id')
            ?? Period::query()->latest('id')->value('id');

        return $schema
            ->components([
                Section::make('Asignación de Docente, Asignatura y Horas Semanales')
                    ->description('Asigna docente, asignatura, grado y horas semanales. El generador automático distribuirá esta materia en todos los grupos del grado seleccionado.')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('period_id')
                            ->label('Periodo Escolar')
                            ->options(fn (): array => Period::query()
                                ->orderByDesc('is_active')
                                ->orderByDesc('id')
                                ->get()
                                ->mapWithKeys(fn (Period $p): array => [
                                    $p->id => "{$p->name} (Tipo {$p->type})" . ($p->is_active ? ' — ACTIVO' : ''),
                                ])
                                ->all())
                            ->default($defaultPeriodId)
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Set $set) => $set('grade', null)),

                        Select::make('grade')
                            ->label('Grado (filtrado por periodo)')
                            ->options(function (Get $get): array {
                                $periodId = $get('period_id');
                                $period = $periodId ? Period::query()->find($periodId) : null;
                                $grades = $period ? $period->allowedGrades() : [1, 2, 3, 4, 5, 6];

                                $options = [];
                                foreach ($grades as $g) {
                                    $options[$g] = "{$g}° Grado";
                                }

                                return $options;
                            })
                            ->required()
                            ->live()
                            ->helperText(function (?int $state, Get $get): ?string {
                                if (! $state) {
                                    return null;
                                }
                                $periodId = $get('period_id');
                                $period = $periodId ? Period::query()->find($periodId) : null;
                                $groups = Group::query()
                                    ->where('grade', $state)
                                    ->when($period !== null, fn ($q) => $q->where('period_type', $period->type))
                                    ->orderBy('letter')
                                    ->pluck('name')
                                    ->all();

                                return empty($groups)
                                    ? "Sin grupos registrados para {$state}° grado."
                                    : 'Se asignará automáticamente a los grupos: ' . implode(', ', $groups);
                            }),

                        Select::make('subject_id')
                            ->label('Asignatura')
                            ->relationship('subject', 'name')
                            ->getOptionLabelFromRecordUsing(fn (Subject $record): string => "{$record->code} - {$record->name}")
                            ->searchable(['code', 'name'])
                            ->preload()
                            ->required()
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule, Get $get): Unique => $rule
                                    ->where('period_id', $get('period_id'))
                                    ->where('grade', $get('grade'))
                            )
                            ->validationMessages([
                                'unique' => 'Esta asignatura ya está asignada en el grado y periodo seleccionados.',
                            ])
                            ->createOptionForm([
                                TextInput::make('code')
                                    ->label('Clave / Código')
                                    ->required()
                                    ->unique(Subject::class, 'code')
                                    ->maxLength(30)
                                    ->placeholder('Ej. PEMA 2'),
                                TextInput::make('name')
                                    ->label('Nombre de la asignatura')
                                    ->required()
                                    ->maxLength(255),
                                ColorPicker::make('color_hex')
                                    ->label('Color en la sábana')
                                    ->default('#FDE9D9')
                                    ->required(),
                            ]),

                        Select::make('teacher_id')
                            ->label('Docente asignado')
                            ->relationship(
                                'teacher',
                                'first_name',
                                fn ($query) => $query->where('is_active', true)->orderBy('last_name')->orderBy('first_name')
                            )
                            ->getOptionLabelFromRecordUsing(fn (Teacher $record): string => $record->full_name)
                            ->searchable(['first_name', 'last_name'])
                            ->preload()
                            ->required()
                            ->live()
                            ->createOptionForm([
                                TextInput::make('first_name')
                                    ->label('Nombre(s)')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('last_name')
                                    ->label('Apellidos')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('email')
                                    ->label('Correo electrónico')
                                    ->email()
                                    ->unique(Teacher::class, 'email')
                                    ->nullable(),
                                TextInput::make('max_weekly_hours')
                                    ->label('Carga máxima semanal')
                                    ->numeric()
                                    ->default(40)
                                    ->required(),
                            ])
                            ->helperText(function (?int $state, Get $get): ?string {
                                if (! $state) {
                                    return null;
                                }
                                $teacher = Teacher::query()->find($state);
                                if (! $teacher) {
                                    return null;
                                }
                                $assigned = $teacher->assignedHoursForPeriod($get('period_id') ? (int) $get('period_id') : null);

                                return "Carga total en este periodo: {$assigned} / {$teacher->max_weekly_hours} hrs máx.";
                            }),

                        TextInput::make('weekly_hours')
                            ->label('Horas semanales totales')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(60)
                            ->default(8)
                            ->suffix('hrs / semana')
                            ->live(onBlur: true)
                            ->helperText(function (?string $state, Get $get): string {
                                $hours = (int) ($state ?? 0);
                                $grade = $get('grade') ? (int) $get('grade') : null;
                                $periodId = $get('period_id') ? (int) $get('period_id') : null;
                                $period = $periodId ? Period::query()->find($periodId) : null;

                                if (! $grade || $hours <= 0) {
                                    return 'Total de horas semanales que se distribuirán entre los grupos del grado seleccionado.';
                                }

                                $groups = Group::query()
                                    ->where('grade', $grade)
                                    ->when($period !== null, fn ($q) => $q->where('period_type', $period->type))
                                    ->orderBy('letter')
                                    ->get();

                                if ($groups->isEmpty()) {
                                    return 'Sin grupos activos en este grado.';
                                }

                                $dist = PeriodSubjectAssignment::distributeHoursAcrossGroups($hours, $groups);
                                $parts = $groups->map(fn (Group $g): string => "{$g->name}: " . ($dist[$g->id] ?? 0) . 'h')->implode(', ');

                                return "Distribución automática en {$groups->count()} grupo(s): {$parts}.";
                            })
                            ->required(),
                    ]),
            ]);
    }
}
