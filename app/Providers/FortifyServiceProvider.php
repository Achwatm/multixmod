<?php

namespace App\Providers;

use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Models\Staff;
use App\Models\Tenant;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\ValidationException;
use Laravel\Fortify\Actions\RedirectIfTwoFactorAuthenticatable;
use Laravel\Fortify\Fortify;
use Laravel\Fortify\LoginRateLimiter;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Fortify's routes are registered twice in routes/web.php: for staff and for tenant users.
        Fortify::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::redirectUserForTwoFactorAuthenticationUsing(RedirectIfTwoFactorAuthenticatable::class);

        Fortify::authenticateUsing(function (Request $request) {
            $provider = Auth::guard(config('fortify.guard'))->getProvider();
            $user = $provider->retrieveByCredentials($request->only(Fortify::username()));

            if (! $user || ! $provider->validateCredentials($user, $request->only('password'))) {
                return null;
            }

            if ($user instanceof Staff && ! $user->is_active) {
                throw ValidationException::withMessages([Fortify::username() => 'This account has been deactivated.']);
            }

            return $user;
        });

        // Include the host, so the same email on two tenants doesn't share one limit.
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by(app(LoginRateLimiter::class)->throttleKeyFor($request).'|'.$request->getHost());
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::loginView(fn () => view($this->area().'.auth.login'));
        Fortify::requestPasswordResetLinkView(fn () => view($this->area().'.auth.forgot-password'));
        Fortify::resetPasswordView(fn (Request $request) => view($this->area().'.auth.reset-password', ['request' => $request]));
        Fortify::confirmPasswordView(fn () => view($this->area().'.auth.confirm-password'));

        // Staff and tenant users reset their password on different routes.
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            $route = $notifiable instanceof Staff ? 'password.reset' : 'tenant.password.reset';

            return url(route($route, [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));
        });
    }

    /**
     * The view folder for the current request: tenant users on a tenant domain, otherwise staff.
     */
    protected function area(): string
    {
        return Tenant::checkCurrent() ? 'tenant' : 'staff';
    }
}
