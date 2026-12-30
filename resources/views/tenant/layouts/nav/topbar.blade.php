<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-header {
            position: sticky;
            top: 0;
            z-index: 45;
            background: color-mix(in srgb, var(--surface) 85%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .tl-header-inner { display: flex; align-items: center; gap: 28px; max-width: 1280px; height: 64px; margin: 0 auto; padding: 0 24px; }
        .tl-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; }
        .tl-links { display: flex; align-self: stretch; gap: 4px; }
        .tl-links a { position: relative; display: flex; align-items: center; gap: 8px; padding: 0 12px; font-size: 14px; font-weight: 500; color: var(--muted); transition: color .15s; }
        .tl-links a:hover, .tl-links a.active { color: var(--text); }
        .tl-links a.active::after { content: ""; position: absolute; left: 12px; right: 12px; bottom: -1px; height: 2px; border-radius: 2px; background: linear-gradient(90deg, var(--accent), var(--accent-2)); }
        .tl-links svg { display: none; }
        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .tl-menu-btn { display: none; }

        .tl-mobile-menu {
            position: fixed;
            top: 64px;
            left: 0;
            right: 0;
            z-index: 44;
            display: none;
            padding: 12px 16px 20px;
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            box-shadow: var(--shadow-lg);
            transform: translateY(-8px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s, transform .2s;
        }
        .nav-open .tl-mobile-menu { transform: none; opacity: 1; pointer-events: auto; }
        .tl-mobile-menu a { display: flex; align-items: center; gap: 12px; height: 46px; padding: 0 12px; font-weight: 500; color: var(--muted); border-radius: 10px; }
        .tl-mobile-menu a.active { color: var(--accent); background: var(--accent-soft); }
        .tl-mobile-user { display: flex; align-items: center; gap: 12px; padding: 14px 12px 0; margin-top: 10px; border-top: 1px solid var(--border); }

        @media (max-width: 899px) {
            .tl-links, .tl-desktop-only { display: none; }
            .tl-menu-btn { display: inline-grid; }
            .tl-mobile-menu { display: block; }
            .tl-header-inner { padding: 0 12px 0 16px; }
            .tl-backdrop { top: 64px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-topbar-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-header-inner">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span> {{ $tenant->name }}</a>
            <nav class="tl-links" aria-label="Main navigation">
                @foreach ($links as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </nav>
            <div class="tl-actions">
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                <span class="avatar tl-desktop-only" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <span class="tl-desktop-only">@include('tenant.layouts.partials.logout')</span>
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-mobile-menu" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
            </div>
        </div>
    </header>

    <div class="tl-backdrop" data-nav-close></div>
    <nav class="tl-mobile-menu tl-chrome" id="tl-mobile-menu" aria-label="Main navigation">
        @foreach ($links as $item)
            @include('tenant.layouts.partials.link')
        @endforeach
        <div class="tl-mobile-user">
            <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ ucfirst($user->role->value) }}</span></div>
            @include('tenant.layouts.partials.logout')
        </div>
    </nav>

    <main class="content">
        @yield('content')
    </main>

    @include('partials.nav.scripts')
    @stack('scripts')
</body>
</html>
