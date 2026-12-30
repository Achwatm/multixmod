<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        body { background: radial-gradient(900px 500px at 50% -10%, color-mix(in srgb, var(--accent) 14%, transparent), transparent 70%), var(--bg); background-attachment: fixed; }
        .tl-header { position: sticky; top: 0; z-index: 40; padding: 14px 20px; }
        .tl-header-inner { display: grid; grid-template-columns: 1fr auto 1fr; align-items: center; gap: 16px; max-width: 1280px; margin: 0 auto; }
        .tl-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; }
        .tl-pill-nav {
            display: flex;
            gap: 2px;
            padding: 5px;
            background: color-mix(in srgb, var(--surface) 75%, transparent);
            backdrop-filter: blur(16px) saturate(160%);
            -webkit-backdrop-filter: blur(16px) saturate(160%);
            border: 1px solid var(--border);
            border-radius: 999px;
            box-shadow: var(--shadow);
        }
        .tl-pill-nav a { display: flex; align-items: center; gap: 8px; height: 36px; padding: 0 16px; font-size: 14px; font-weight: 500; color: var(--muted); border-radius: 999px; transition: color .15s, background .15s; }
        .tl-pill-nav a:hover { color: var(--text); }
        .tl-pill-nav a.active { color: #fff; background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, var(--accent-2))); box-shadow: 0 6px 18px -8px var(--accent); }
        .tl-pill-nav .tl-icon { width: 16px; height: 16px; }
        .tl-actions { display: flex; align-items: center; justify-content: flex-end; gap: 12px; }

        @media (max-width: 767px) {
            /* backdrop-filter on .tl-header itself would pin the fixed pill to the header. */
            .tl-header { padding: 12px 16px; }
            .tl-header::before { content: ""; position: absolute; inset: 0; z-index: -1; background: color-mix(in srgb, var(--bg) 80%, transparent); backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); }
            .tl-header-inner { grid-template-columns: 1fr auto; }
            .tl-pill-nav {
                position: fixed;
                left: 50%;
                bottom: calc(16px + env(safe-area-inset-bottom));
                z-index: 45;
                padding: 6px;
                transform: translateX(-50%);
                box-shadow: var(--shadow-lg);
            }
            .tl-pill-nav a { flex-direction: column; justify-content: center; gap: 2px; width: 64px; height: 52px; padding: 0; font-size: 10px; border-radius: 22px; }
            .tl-pill-nav .tl-icon { width: 20px; height: 20px; }
            .tl-pill-layout .content { padding-bottom: 140px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-pill-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-header-inner">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span> {{ $tenant->name }}</a>
            <nav class="tl-pill-nav" aria-label="Main navigation">
                @foreach ($links as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </nav>
            <div class="tl-actions">
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                @include('tenant.layouts.partials.logout')
            </div>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>

    @include('partials.nav.scripts')
    @stack('scripts')
</body>
</html>
