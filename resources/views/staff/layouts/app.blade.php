@php($staff = auth('staff')->user())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ config('app.name') }} Staff</title>
    @include('partials.app-styles')
    @stack('styles')
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('admin.dashboard') }}">
                <span class="logo-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                </span>
                {{ config('app.name') }} · Staff
            </a>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
                <a href="{{ route('admin.tenants.index') }}" @class(['active' => request()->routeIs('admin.tenants.*')])>Tenants</a>
                <a href="{{ route('admin.security') }}" @class(['active' => request()->routeIs('admin.security')])>Security</a>
            </nav>

            <div class="user">
                @include('partials.theme-switch', ['action' => route('admin.theme')])
                <span class="avatar">{{ mb_strtoupper(mb_substr($staff->name, 0, 1)) }}</span>
                <span class="name">{{ $staff->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-link">Log out</button>
                </form>
            </div>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>
    @stack('scripts')
</body>
</html>
