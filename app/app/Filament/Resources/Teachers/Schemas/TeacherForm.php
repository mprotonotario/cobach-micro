<?php

namespace App\Filament\Resources\Teachers\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del Docente')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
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
                            ->unique(ignoreRecord: true)
                            ->nullable()
                            ->maxLength(255),

                        TextInput::make('max_weekly_hours')
                            ->label('Carga máxima semanal (hrs)')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(60)
                            ->default(40)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Docente activo')
                            ->default(true)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
