@php
    $tenant = \App\Models\Tenant::current()->loadMissing(['theme', 'modules']);
    $cardIcon = match (true) {
        request()->routeIs('tenant.password.request', 'tenant.password.email') => 'mail',
        request()->routeIs('tenant.password.reset', 'tenant.password.update') => 'lock',
        request()->routeIs('tenant.password.confirm') => 'shield',
        default => 'key',
    };
    [$headline, $text] = match (true) {
        request()->routeIs('tenant.password.request', 'tenant.password.email') => ['Back in a minute.', "We will email you a link to choose a new password for your {$tenant->name} account."],
        request()->routeIs('tenant.password.reset', 'tenant.password.update') => ['Nearly there.', "Pick a new password and you are back in the {$tenant->name} portal."],
        request()->routeIs('tenant.password.confirm') => ['Just checking it is you.', 'Pages like your profile ask for your password again before you continue.'],
        default => ["Your {$tenant->name} portal.", "Sign in to see your account and everything {$tenant->name} shares with you."],
    };
    $moduleIcons = ['Clients' => 'briefcase', 'Products' => 'package', 'Orders' => 'cart', 'Invoices' => 'receipt', 'Messages' => 'message', 'Tasks' => 'checklist', 'Processes' => 'workflow', 'Lists' => 'list'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ $tenant->name }}</title>
    @include('partials.favicon')
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/css/portal-preview.css', 'resources/css/auth.css', 'resources/js/auth.js'])
    @include('partials.tenant-theme')
</head>
<body>
    <main class="guest auth-split">
        <div class="auth-main">
            <a class="guest-brand" href="{{ route('tenant.home') }}">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                {{ $tenant->name }}
            </a>

            <div class="guest-inner">
                <div class="card auth-card">
                    <span class="auth-card-icon"><x-icon :name="$cardIcon" class="auth-card-svg" /></span>
                    @yield('content')
                </div>
            </div>

            <div class="guest-footer">
                <a href="{{ route('tenant.home') }}">&larr; Back to {{ $tenant->name }}</a>
            </div>
        </div>

        <aside class="auth-aside">
            <div class="auth-panel">
                <h2>{{ $headline }}</h2>
                <p>{{ $text }}</p>

                @if ($tenant->modules->isNotEmpty())
                    <ul class="auth-chips" aria-label="Modules in the portal">
                        @foreach ($tenant->modules->sortBy('name') as $module)
                            <li><x-icon :name="$moduleIcons[$module->name] ?? 'puzzle'" class="inline-icon" /> {{ $module->name }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="portals">
                    @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'mode' => 'light', 'class' => 'portal-left'])
                    @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'class' => 'portal-center'])
                    @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'mode' => 'dark', 'class' => 'portal-right'])
                </div>
            </div>
        </aside>
    </main>
</body>
</html>
