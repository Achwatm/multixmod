@php($tenant = \App\Models\Tenant::current())
@php($user = auth('web')->user())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ $tenant->name }}</title>
    @include('partials.app-styles')
    @include('partials.tenant-theme')
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('tenant.dashboard') }}">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                {{ $tenant->name }}
            </a>

            <nav class="nav">
                <a href="{{ route('tenant.dashboard') }}" @class(['active' => request()->routeIs('tenant.dashboard')])>Dashboard</a>
                <a href="{{ route('tenant.profile') }}" @class(['active' => request()->routeIs('tenant.profile')])>Profile</a>
            </nav>

            <div class="user">
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <span class="name">{{ $user->name }}</span>
                <form method="POST" action="{{ route('tenant.logout') }}">
                    @csrf
                    <button type="submit" class="btn-link">Log out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>
</body>
</html>
