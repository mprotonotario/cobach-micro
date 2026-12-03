<?php

namespace App\Filament\Resources\Periods\RelationManagers;

use App\Models\GlobalBlock;
use App\Models\ScheduleSlot;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\ColorColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class GlobalBlocksRelationManager extends RelationManager
{
    protected static string $relationship = 'globalBlocks';

    protected static ?string $title = 'Paso 1: Bloques Globales (Tutoría y Trabajo Colegiado)';

    protected static ?string $modelLabel = 'Bloque Global';

    protected static ?string $pluralModelLabel = 'Bloques Globales';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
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
                    ->afterStateHydrated(function (Select $component, ?GlobalBlock $record): void {
                        if ($record !== null) {
                            $component->state($record->time_block);
                        }
                    })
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
                    ->label('Etiqueta institucional')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Ej. TUTOR RESPONSABLE'),

                ColorPicker::make('color_hex')
                    ->label('Color en la sábana')
                    ->default('#FFFF00')
                    ->required(),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('day_of_week')
                    ->label('Día')
                    ->formatStateUsing(fn (int $state): string => ScheduleSlot::DAYS[$state] ?? (string) $state)
                    ->badge()
                    ->color('info')
                    ->sortable(),

                TextColumn::make('time_block')
                    ->label('Bloque horario')
                    ->badge()
                    ->color('gray'),

                TextColumn::make('name')
                    ->label('Etiqueta')
                    ->searchable()
                    ->weight('bold'),

                ColorColumn::make('color_hex')
                    ->label('Color'),
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('day_of_week');
    }
}
