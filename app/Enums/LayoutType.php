<?php

namespace App\Enums;

enum LayoutType: string
{
    case App = 'app';
    case Auth = 'auth';

    public function label(): string
    {
        return match ($this) {
            self::App => 'App layout',
            self::Auth => 'Auth layout',
        };
    }

    /**
     * The view used when neither the tenant's layout nor the default one can be rendered.
     */
    public function fallbackView(): string
    {
        return match ($this) {
            self::App => 'tenant.layouts.nav.classic',
            self::Auth => 'tenant.layouts.auth.split',
        };
    }
}
