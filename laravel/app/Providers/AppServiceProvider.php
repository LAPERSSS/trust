<?php

namespace App\Providers;

use App\Models\Pengguna;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        date_default_timezone_set('Asia/Jakarta');
        Gate::define('admin', fn (Pengguna $pengguna) => $pengguna->peran === 'admin');
    }
}
