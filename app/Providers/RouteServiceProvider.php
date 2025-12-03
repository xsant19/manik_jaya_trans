<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }

    protected function mapAdminRoutes()
    {
        Route::middleware(['web', 'auth', 'admin'])
            ->prefix('admin')
            ->namespace('\Admin')
            ->group(base_path('routes/admin.php'));
    }
}


