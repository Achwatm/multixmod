<?php

namespace App\Providers;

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
        // Lets a plain `php artisan migrate` (run on deploy) migrate the landlord database.
        // Tenant migrations run separately via `tenants:artisan`.
        $this->loadMigrationsFrom(database_path('migrations/landlord'));
    }
}
