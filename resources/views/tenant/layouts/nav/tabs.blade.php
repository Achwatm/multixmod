<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-header { position: sticky; top: 0; z-index: 40; background: var(--surface); border-bottom: 1px solid var(--border); }
        .tl-row { max-width: 1280px; margin: 0 auto; padding: 0 24px; }
        .tl-row-top { display: flex; align-items: center; gap: 14px; height: 60px; }
        .tl-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; }
        .tl-slash { font-size: 22px; font-weight: 300; color: var(--border); }
        .tl-page { font-size: 14px; font-weight: 600; color: var(--muted); }
        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }

        .tl-tabs { position: relative; z-index: 0; display: flex; gap: 4px; overflow-x: auto; scrollbar-width: none; }
        .tl-tabs::-webkit-scrollbar { display: none; }
        .tl-tabs a { position: relative; display: flex; flex-shrink: 0; align-items: center; gap: 8px; height: 46px; padding: 0 12px; font-size: 14px; font-weight: 500; color: var(--muted); white-space: nowrap; }
        .tl-tabs a::before { content: ""; position: absolute; inset: 7px 0; z-index: -1; border-radius: 8px; transition: background .15s; }
        .tl-tabs a:hover { color: var(--text); }
        .tl-tabs a:hover::before { background: var(--surface-2); }
        .tl-tabs a.active { color: var(--text); }
        .tl-tabs a.active::after { content: ""; position: absolute; left: 8px; right: 8px; bottom: 0; height: 2px; border-radius: 2px 2px 0 0; background: var(--accent); }
        .tl-tabs .tl-icon { width: 17px; height: 17px; }

        @media (max-width: 767px) {
            .tl-row { padding: 0 12px 0 16px; }
            .tl-slash, .tl-page, .tl-desktop-only { display: none; }
            .tl-tabs { margin: 0 -12px 0 -16px; padding: 0 12px 0 16px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-tabs-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-row tl-row-top">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span> {{ $tenant->name }}</a>
            <span class="tl-slash">/</span>
            <span class="tl-page">@yield('title')</span>
            <div class="tl-actions">
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                <span class="avatar tl-desktop-only" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                @include('tenant.layouts.partials.logout')
            </div>
        </div>
        <div class="tl-row">
            <nav class="tl-tabs" aria-label="Main navigation">
                @foreach ($links as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </nav>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>

    @include('partials.nav.scripts')
    @stack('scripts')
</body>
</html>
