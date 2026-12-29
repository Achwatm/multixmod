<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }} Staff</title>
    @include('staff.partials.styles')
    <style>
        .topbar { background: var(--surface); border-bottom: 1px solid var(--border); }
        .topbar-inner, .content { max-width: 960px; margin: 0 auto; padding: 0 16px; }
        .topbar-inner { display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 56px; flex-wrap: wrap; }
        .brand { font-weight: 700; color: var(--text); }
        .nav { display: flex; align-items: center; gap: 20px; }
        .nav a.active { font-weight: 600; color: var(--text); }
        .user { display: flex; align-items: center; gap: 12px; }
        .content { padding-top: 32px; padding-bottom: 32px; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('admin.dashboard') }}">{{ config('app.name') }} · Staff</a>

            <nav class="nav">
                <a href="{{ route('admin.dashboard') }}" @class(['active' => request()->routeIs('admin.dashboard')])>Dashboard</a>
                <a href="{{ route('admin.security') }}" @class(['active' => request()->routeIs('admin.security')])>Security</a>
            </nav>

            <div class="user">
                <span class="muted">{{ auth('staff')->user()->name }}</span>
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
</body>
</html>
