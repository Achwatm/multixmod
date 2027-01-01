@php
    $tenants = \App\Models\Tenant::query()->with('theme')->orderBy('id')->limit(2)->get();
    $palettes = $tenants->map(fn ($tenant) => [\App\Models\Theme::palette($tenant->theme, 'light')['accent'], \App\Models\Theme::palette($tenant->theme, 'dark')['accent']]);
    $adminUrl = parse_url(route('admin.dashboard'));
    $cardIcon = match (true) {
        request()->routeIs('password.request', 'password.email') => 'mail',
        request()->routeIs('password.reset', 'password.update') => 'lock',
        request()->routeIs('password.confirm') => 'shield',
        default => 'key',
    };
    [$headline, $text] = match (true) {
        request()->routeIs('password.request', 'password.email') => ['Back in a minute.', 'We will email you a link to choose a new password for your staff account.'],
        request()->routeIs('password.reset', 'password.update') => ['Nearly there.', 'Pick a new password and you are back to looking after your tenants.'],
        request()->routeIs('password.confirm') => ['Just checking it is you.', 'Pages like security settings ask for your password again before you continue.'],
        default => ['Every tenant, one staff login.', 'Manage tenants, staff, themes and modules from one place.'],
    };
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ config('app.name') }} Staff</title>
    @include('partials.favicon')
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/css/portal-preview.css', 'resources/css/auth.css', 'resources/js/auth.js'])
</head>
<body>
    <main class="guest auth-split" style="@foreach ($palettes as $i => [$light, $dark])--t{{ $i + 1 }}: {{ $light }}; --t{{ $i + 1 }}d: {{ $dark }}; @endforeach">
        <div class="auth-main">
            <div class="auth-theme">@include('partials.theme-switch', ['action' => null])</div>
            <a class="guest-brand" href="{{ route('home') }}">
                @include('partials.platform-logo', ['size' => 34])
                {{ config('app.name') }} · Staff
            </a>

            <div class="guest-inner">
                <div class="card auth-card">
                    <span class="auth-card-icon"><x-icon :name="$cardIcon" class="auth-card-svg" /></span>
                    @yield('content')
                </div>
            </div>

            <div class="guest-footer">
                <a href="{{ route('home') }}">&larr; Back to {{ config('app.name') }}</a>
            </div>
        </div>

        <aside class="auth-aside">
            <div class="auth-panel">
                <h2>{{ $headline }}</h2>
                <p>{{ $text }}</p>

                @if ($tenants->isNotEmpty())
                    <ul class="auth-chips" aria-label="Tenants">
                        @foreach ($tenants as $i => $tenant)
                            <li><i style="--d: {{ $palettes[$i][0] }}; --dd: {{ $palettes[$i][1] }}"></i> {{ $tenant->name }}</li>
                        @endforeach
                    </ul>
                @endif

                <div class="portals">
                    @if ($tenants->get(0))
                        @include('partials.portal-preview', ['theme' => $tenants[0]->theme, 'name' => $tenants[0]->name, 'url' => $tenants[0]->domain, 'class' => 'portal-left'])
                    @endif
                    @include('partials.portal-preview', ['theme' => null, 'name' => config('app.name').' Staff', 'url' => $adminUrl['host'].($adminUrl['path'] ?? ''), 'class' => 'portal-center'])
                    @if ($tenants->get(1))
                        @include('partials.portal-preview', ['theme' => $tenants[1]->theme, 'name' => $tenants[1]->name, 'url' => $tenants[1]->domain, 'class' => 'portal-right'])
                    @endif
                </div>
            </div>
        </aside>
    </main>
</body>
</html>
