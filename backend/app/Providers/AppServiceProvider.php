<?php

namespace App\Providers;

use App\Models\User;
use App\Services\Authorization\PermissionService;
use Illuminate\Support\Facades\Gate;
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
        Gate::before(function (?User $user, string $ability) {
            if (!$user) {
                return null;
            }

            return app(PermissionService::class)
                ->hasPermission($user, $ability) ? true : null;
        });
    }
}
