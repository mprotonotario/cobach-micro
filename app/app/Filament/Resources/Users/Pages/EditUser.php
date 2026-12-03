<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use App\Services\ImpersonationService;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('impersonate')
                ->label('Iniciar sesión como este usuario')
                ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                ->color('warning')
                ->requiresConfirmation()
                ->modalHeading(fn (User $record): string => "Iniciar sesión como {$record->name}")
                ->modalDescription(fn (User $record): string => "Vas a suplantar la sesión de {$record->name} ({$record->email}). Podrás volver a tu cuenta desde la barra superior.")
                ->hidden(fn (User $record, ImpersonationService $impersonation): bool => ! $impersonation->canImpersonate($record))
                ->action(function (User $record, ImpersonationService $impersonation) {
                    $impersonation->start($record);

                    Notification::make()
                        ->title("Sesión iniciada como {$record->name}")
                        ->info()
                        ->send();

                    return redirect()->to(Filament::getUrl());
                }),

            DeleteAction::make()
                ->hidden(fn (User $record): bool => $record->id === auth()->id()),
        ];
    }
}
