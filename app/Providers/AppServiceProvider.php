<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\User;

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
        // --- 1. DEFINISI GATE UNTUK ADMIN ---
        // Artinya: Yang boleh lewat pintu 'isAdmin' hanya user dengan role 'admin'
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
        });

        // --- 2. DEFINISI GATE UNTUK MANAGER ---
        Gate::define('isManager', function (User $user) {
            return $user->role === 'manager';
        });

        // --- 3. DEFINISI GATE UNTUK SUPERVISOR ---
        Gate::define('isSupervisor', function (User $user) {
            return $user->role === 'supervisor';
        });
        
        // --- 4. DEFINISI GATE UNTUK TEKNISI ---
        Gate::define('isTechnician', function (User $user) {
            return $user->role === 'technician';
        });
    }
}