<?php

namespace App\Filament\Resources\Groups\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class GroupForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Configuración del Grupo')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('grade')
                            ->label('Grado / Semestre')
                            ->options([
                                1 => '1° Semestre',
                                2 => '2° Semestre',
                                3 => '3° Semestre',
                                4 => '4° Semestre',
                                5 => '5° Semestre',
                                6 => '6° Semestre',
                            ])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (?int $state, Get $get, Set $set): void {
                                if ($state) {
                                    $set('period_type', in_array($state, [1, 3, 5], true) ? 'A' : 'B');
                                    $letter = strtoupper((string) ($get('letter') ?? 'A'));
                                    $set('name', "{$state}{$letter}");
                                }
                            }),

                        TextInput::make('letter')
                            ->label('Letra')
                            ->required()
                            ->maxLength(10)
                            ->default('A')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (?string $state, Get $get, Set $set): void {
                                $grade = $get('grade');
                                if ($grade && $state) {
                                    $set('name', $grade . strtoupper(trim($state)));
                                }
                            }),

                        TextInput::make('name')
                            ->label('Nombre del grupo')
                            ->disabled()
                            ->dehydrated()
                            ->maxLength(20),

                        Select::make('period_type')
                            ->label('Tipo de Periodo')
                            ->options([
                                'A' => 'Periodo A (Grados 1, 3, 5)',
                                'B' => 'Periodo B (Grados 2, 4, 6)',
                            ])
                            ->disabled()
                            ->dehydrated(),
                    ]),
            ]);
    }
}
