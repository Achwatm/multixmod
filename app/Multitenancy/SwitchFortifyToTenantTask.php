<?php

namespace App\Multitenancy;

use Spatie\Multitenancy\Contracts\IsTenant;
use Spatie\Multitenancy\Tasks\SwitchTenantTask;

/**
 * Points authentication and Fortify at tenant users while a tenant is current.
 *
 * config/auth.php and config/fortify.php are set up for staff on the main domain. On a tenant
 * domain the tenant is determined before routing, so the whole request uses these values.
 */
class SwitchFortifyToTenantTask implements SwitchTenantTask
{
    /** @var array<string, mixed>|null */
    protected ?array $original = null;

    public function makeCurrent(IsTenant $tenant): void
    {
        $this->original ??= config()->getMany([
            'auth.defaults.guard',
            'auth.defaults.passwords',
            'fortify.guard',
            'fortify.passwords',
            'fortify.home',
            'fortify.redirects',
        ]);

        config([
            'auth.defaults.guard' => 'web',
            'auth.defaults.passwords' => 'users',
            'fortify.guard' => 'web',
            'fortify.passwords' => 'users',
            'fortify.home' => '/dashboard',
            'fortify.redirects' => [
                'logout' => '/login',
                'password-reset' => '/login',
            ],
        ]);
    }

    public function forgetCurrent(): void
    {
        if ($this->original !== null) {
            config($this->original);
            $this->original = null;
        }
    }
}
