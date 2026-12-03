<?php

namespace App\Filament\Resources\Periods\Pages;

use App\Filament\Resources\Periods\PeriodResource;
use App\Models\Group;
use App\Models\ScheduleSlot;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Pages\CreateRecord;
use Filament\Resources\Pages\CreateRecord\Concerns\HasWizard;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Support\Icons\Heroicon;

class CreatePeriod extends CreateRecord
{
    use HasWizard;

    protected static string $resource = PeriodResource::class;

    /**
     * @return array<int, Step>
     */
    protected function getSteps(): array
    {
        return [
            Step::make('Periodo y Grupos')
                ->description('Define el nombre y tipo (A o B)')
                ->icon(Heroicon::OutlinedCalendarDays)
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nombre del periodo')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Ej. 2026-2027 B'),

                    Select::make('type')
                        ->label('Tipo de periodo')
                        ->options([
                            'A' => 'Periodo A (Grados 1°, 3°, 5°)',
                            'B' => 'Periodo B (Grados 2°, 4°, 6°)',
                        ])
                        ->required()
                        ->default('B')
                        ->live(),

                    Toggle::make('is_active')
                        ->label('Activar este periodo al guardar')
                        ->default(true),

                    Placeholder::make('groups_preview')
                        ->label('Grupos habilitados para este periodo')
                        ->content(function (Get $get): string {
                            $type = $get('type');
                            if (! $type) {
                                return 'Selecciona un tipo de periodo.';
                            }

                            $groups = Group::query()
                                ->where('period_type', $type)
                                ->orderBy('grade')
                                ->orderBy('letter')
                                ->pluck('name')
                                ->all();

                            return empty($groups)
                                ? "No hay grupos registrados para el tipo {$type}."
                                : implode(', ', $groups);
                        }),
                ]),

            Step::make('Bloques Globales')
                ->description('Tutoría y Trabajo Colegiado')
                ->icon(Heroicon::OutlinedLockClosed)
                ->schema([
                    Repeater::make('globalBlocks')
                        ->label('Bloques globales institucionales')
                        ->relationship('globalBlocks')
                        ->columns(4)
                        ->defaultItems(0)
                        ->addActionLabel('Agregar bloque global')
                        ->schema([
                            Select::make('day_of_week')
                                ->label('Día de la semana')
                                ->options(ScheduleSlot::DAYS)
                                ->required(),

                            Select::make('time_block')
                                ->label('Bloque horario')
                                ->options(array_combine(ScheduleSlot::TIME_BLOCKS, ScheduleSlot::TIME_BLOCKS))
                                ->required()
                                ->dehydrated(false)
                                ->live()
                                ->afterStateUpdated(function (?string $state, Set $set): void {
                                    if ($state && str_contains($state, '-')) {
                                        [$start, $end] = ScheduleSlot::timeBlockToStartEnd($state);
                                        $set('start_time', $start);
                                        $set('end_time', $end);
                                    }
                                }),

                            Hidden::make('start_time')->required(),
                            Hidden::make('end_time')->required(),

                            TextInput::make('name')
                                ->label('Etiqueta del bloque')
                                ->required()
                                ->placeholder('Ej. TUTOR RESPONSABLE'),

                            ColorPicker::make('color_hex')
                                ->label('Color')
                                ->default('#FFFF00')
                                ->required(),
                        ]),
                ]),
        ];
    }
}
