<?php

namespace App\Filament\Resources\Periods\Schemas;

use App\Models\Group;
use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class PeriodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Configuración del Periodo Escolar')
                    ->columnSpanFull()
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
                            ->live(),

                        Toggle::make('is_active')
                            ->label('Periodo activo')
                            ->helperText('Al activar este periodo se desactivarán automáticamente los demás periodos.')
                            ->default(false),

                        Placeholder::make('enabled_groups_preview')
                            ->label('Grupos habilitados automáticamente')
                            ->content(function (Get $get): string {
                                $type = $get('type');
                                if (! $type) {
                                    return 'Selecciona el tipo de periodo (A o B) para ver los grupos habilitados.';
                                }

                                $groups = Group::query()
                                    ->where('period_type', $type)
                                    ->orderBy('grade')
                                    ->orderBy('letter')
                                    ->pluck('name')
                                    ->all();

                                return empty($groups)
                                    ? "No hay grupos registrados para el periodo {$type}."
                                    : implode(', ', $groups);
                            }),
                    ]),
            ]);
    }
}
