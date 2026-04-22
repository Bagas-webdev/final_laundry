<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate; // Tambahkan ini
use App\Models\User; // Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Definisikan aturan 'admin-only'
        Gate::define('admin-only', function (User $user) {
            return $user->role === 'admin';
        });
    }
}
