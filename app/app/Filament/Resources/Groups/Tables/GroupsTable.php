<?php

namespace App\Filament\Resources\Groups\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class GroupsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Grupo')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('grade')
                    ->label('Grado')
                    ->suffix('°')
                    ->sortable(),

                TextColumn::make('letter')
                    ->label('Letra')
                    ->sortable(),

                TextColumn::make('period_type')
                    ->label('Periodo')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'A' ? 'info' : 'warning')
                    ->formatStateUsing(fn (string $state): string => "Tipo {$state}"),
            ])
            ->filters([
                SelectFilter::make('period_type')
                    ->label('Tipo de Periodo')
                    ->options([
                        'A' => 'Periodo A (1, 3, 5)',
                        'B' => 'Periodo B (2, 4, 6)',
                    ]),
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
            ->defaultSort('name');
    }
}
