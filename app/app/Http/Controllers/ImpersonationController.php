<?php

namespace App\Http\Controllers;

use App\Filament\Resources\Users\UserResource;
use App\Services\ImpersonationService;
use Filament\Notifications\Notification;
use Illuminate\Http\RedirectResponse;

class ImpersonationController extends Controller
{
    public function leave(ImpersonationService $impersonation): RedirectResponse
    {
        $impersonator = $impersonation->leave();

        if ($impersonator === null) {
            return redirect('/admin');
        }

        Notification::make()
            ->title('Sesión restaurada')
            ->body("Has vuelto a tu cuenta de {$impersonator->name}.")
            ->success()
            ->send();

        return redirect(UserResource::getUrl());
    }
}
