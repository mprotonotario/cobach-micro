<?php

namespace App\Filament\Resources\Subjects\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SubjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos de la Asignatura')
                    ->columnSpanFull()
                    ->columns(['default' => 1, 'md' => 4])
                    ->schema([
                        TextInput::make('code')
                            ->label('Clave / Código')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(30)
                            ->placeholder('Ej. PEMA 2')
                            ->columnSpan(['md' => 1]),

                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Ej. Pensamiento Matemático 2')
                            ->columnSpan(['md' => 2]),

                        ColorPicker::make('color_hex')
                            ->label('Color en sábana')
                            ->default('#FDE9D9')
                            ->required()
                            ->columnSpan(['md' => 1]),
                    ]),
            ]);
    }
}
