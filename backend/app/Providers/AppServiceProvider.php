<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Authorization\PermissionService;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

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
    public function boot(): void {
        RateLimiter::for('invitation-accept', function ($request) {
            return Limit::perMinute(5)
                ->by('invitation-accept:'.sha1((string) $request->route('token')).'|'.$request->ip());
        });

        RateLimiter::for('invitation-send', function ($request) {
            return Limit::perMinutes(5, 3)
                ->by('invitation-send:'.($request->user()?->id ?? $request->ip()));
        });

        Gate::before(function (?User $user, string $ability) {
            if (!$user) {
                return null;
            }

            return app(PermissionService::class)
                ->hasPermission($user, $ability) ? true : null;
        });
    }
}
