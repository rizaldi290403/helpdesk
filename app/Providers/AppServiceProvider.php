<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::define('it', fn (User $user) => $user->role === 'it');
        Gate::define('admin', fn (User $user) => $user->role === 'admin');
        Gate::define('user', fn (User $user) => $user->role === 'user');
        Gate::define('supervisor', fn (User $user) => $user->role === 'supervisor');

        Gate::define('daily-check-view', fn (User $user) =>
            in_array($user->role, ['admin', 'supervisor', 'it'], true)
        );
        Gate::define('daily-check-manage', fn (User $user) =>
            $user->role === 'it'
        );
    }


}