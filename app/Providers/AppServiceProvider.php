<?php

namespace App\Providers;

use App\Enums\ThemeMode;
use App\Models\Message;
use App\Models\Tenant;
use App\Navigation\TenantNavigation;
use Illuminate\Database\Eloquent\Relations\Relation;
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

        Relation::morphMap(Message::RELATED);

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

        View::composer('tenant.layouts.auth.*', function ($view) {
            $tenant = Tenant::current()->loadMissing(['theme', 'modules']);
            $view->with([
                'tenant' => $tenant,
                'cardIcon' => match (true) {
                    request()->routeIs('tenant.password.request', 'tenant.password.email') => 'mail',
                    request()->routeIs('tenant.password.reset', 'tenant.password.update') => 'lock',
                    request()->routeIs('tenant.password.confirm') => 'shield',
                    default => 'key',
                },
            ]);
            [$headline, $text] = match (true) {
                request()->routeIs('tenant.password.request', 'tenant.password.email') => ['Back in a minute.', "We will email you a link to choose a new password for your {$tenant->name} account."],
                request()->routeIs('tenant.password.reset', 'tenant.password.update') => ['Nearly there.', "Pick a new password and you are back in the {$tenant->name} portal."],
                request()->routeIs('tenant.password.confirm') => ['Just checking it is you.', 'Pages like your profile ask for your password again before you continue.'],
                default => ["Your {$tenant->name} portal.", "Sign in to see your account and everything {$tenant->name} shares with you."],
            };
            $view->with(['headline' => $headline, 'text' => $text]);
        });
    }
}
