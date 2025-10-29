<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;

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
          // Define @can('role') here
          Gate::define('superadmin', function (User $user) {
            return $user->role === 'Superadmin';
        });
        Gate::define('admin', function (User $user) {
            return $user->role === 'Admin';
        });
        Gate::define('manager', function (User $user) {
            return $user->role === 'Manager';
        });
        Gate::define('staff', function (User $user) {
            return $user->role === 'Staff';
        });
        Gate::define('user', function (User $user) {
            return $user->role === 'User';
        });

        Paginator::useBootstrapFour();
    }


}
