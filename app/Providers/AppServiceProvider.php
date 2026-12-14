<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paksa HTTPS saat berjalan di Wasmer
        if (str_contains(config('app.url'), 'wasmer.app') || env('APP_ENV') === 'production') {
            URL::forceScheme('https');
        }

        // Otomatis pastikan akun admin tersedia di database
        try {
            if (Schema::hasTable('users')) {
                User::updateOrCreate(
                    ['username' => 'admin'],
                    [
                        'name' => 'Administrator',
                        'password' => Hash::make('Admin123!'),
                        'role' => 'admin',
                    ]
                );
            }
        } catch (\Throwable $e) {
            // Abaikan error jika database belum siap saat build
        }
    }
}
