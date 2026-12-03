<?php

namespace App\Providers;

use App\Policies\PermissionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Gate::policy(Permission::class, PermissionPolicy::class);

        if (
            str_starts_with((string) config('app.url'), 'https://')
            || (! $this->app->runningInConsole() && (request()->isSecure() || request()->header('X-Forwarded-Proto') === 'https'))
        ) {
            URL::forceScheme('https');
        }
    }
}
