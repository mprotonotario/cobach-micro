<?php

namespace App\Filament\Resources\Users\Tables;

use App\Models\User;
use App\Services\ImpersonationService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('ID')
                    ->sortable(),

                TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('email')
                    ->label('Correo electrónico')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('roles.name')
                    ->label('Roles')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'superuser' => 'danger',
                        'administrador' => 'warning',
                        default => 'info',
                    })
                    ->searchable(),

                TextColumn::make('created_at')
                    ->label('Creado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Actualizado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('roles')
                    ->label('Rol')
                    ->relationship('roles', 'name')
                    ->preload(),
            ])
            ->recordActions([
                Action::make('impersonate')
                    ->label('Iniciar sesión como')
                    ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                    ->color('warning')
                    ->requiresConfirmation()
                    ->modalHeading(fn (User $record): string => "Iniciar sesión como {$record->name}")
                    ->modalDescription(fn (User $record): string => "Vas a suplantar la sesión de {$record->name} ({$record->email}). Podrás regresar a tu cuenta desde la barra superior en cualquier momento.")
                    ->hidden(fn (User $record, ImpersonationService $impersonation): bool => ! $impersonation->canImpersonate($record))
                    ->action(function (User $record, ImpersonationService $impersonation) {
                        $impersonation->start($record);

                        Notification::make()
                            ->title("Sesión iniciada como {$record->name}")
                            ->info()
                            ->send();

                        return redirect()->to(Filament::getUrl());
                    }),

                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (User $record): bool => $record->id === auth()->id()),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
