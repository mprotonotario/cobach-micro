<?php

namespace App\Services;

use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;

class ImpersonationService
{
    public const SESSION_KEY = 'impersonator_id';

    public function isImpersonating(): bool
    {
        return session()->has(self::SESSION_KEY);
    }

    public function impersonator(): ?User
    {
        $id = session()->get(self::SESSION_KEY);

        return $id ? User::query()->find($id) : null;
    }

    public function canImpersonate(User $target): bool
    {
        $current = Filament::auth()->user() ?? Auth::user();
        if (! $current instanceof User) {
            return false;
        }

        if ($this->isImpersonating()) {
            return false;
        }

        if ((int) $current->getKey() === (int) $target->getKey()) {
            return false;
        }

        return $current->hasRole('superuser');
    }

    public function start(User $target): void
    {
        $current = Filament::auth()->user() ?? Auth::user();
        abort_unless($current instanceof User && $this->canImpersonate($target), 403);

        $guard = Filament::getAuthGuard();

        session()->put(self::SESSION_KEY, $current->getKey());
        Auth::guard($guard)->login($target);
        session()->put("password_hash_{$guard}", $target->getAuthPassword());
    }

    public function leave(): ?User
    {
        $impersonatorId = session()->pull(self::SESSION_KEY);
        if (! $impersonatorId) {
            return null;
        }

        $impersonator = User::query()->find($impersonatorId);
        abort_unless($impersonator !== null && $impersonator->hasRole('superuser'), 403);

        $guard = Filament::getAuthGuard();

        Auth::guard($guard)->login($impersonator);
        session()->put("password_hash_{$guard}", $impersonator->getAuthPassword());

        return $impersonator;
    }
}
