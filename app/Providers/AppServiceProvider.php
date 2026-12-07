<?php

namespace App\Providers;

use App\Models\User;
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
    public function boot(): void
    {
        // Two roles. Every signed-in account may add and edit; the rest is for administrators.
        Gate::define('write', fn (User $user): bool => true);
        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());
        Gate::define('delete-records', fn (User $user): bool => $user->isAdmin());
    }
}
