<?php

namespace App\Providers;

use App\Enums\ThemeMode;
use App\Models\Tenant;
use App\Navigation\TenantNavigation;
use Illuminate\Support\Facades\View;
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

        // The logged-in user's light / dark choice for <html data-theme>, dark for guests. The default
        // guard is staff on the main domain and tenant users on tenant domains.
        View::composer(['staff.layouts.*', 'tenant.layouts.*', 'staff.welcome', 'tenant.welcome'], function ($view) {
            $view->with('themeMode', (auth()->user()?->theme ?? ThemeMode::Dark)->value);
        });

        View::composer('tenant.layouts.nav.*', function ($view) {
            $view->with([
                'tenant' => Tenant::current(),
                'user' => auth()->user(),
                'groups' => TenantNavigation::groups(),
                'links' => TenantNavigation::links(),
            ]);
        });
    }
}
