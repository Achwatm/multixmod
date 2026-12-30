<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-layout { display: grid; grid-template-columns: 272px minmax(0, 1fr); min-height: 100vh; }
        .tl-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            padding: 20px 16px;
            overflow-y: auto;
            background: var(--surface);
            border-right: 1px solid var(--border);
        }
        .tl-brand { display: flex; align-items: center; gap: 10px; padding: 0 8px 8px; font-weight: 700; }
        .tl-brand small { display: block; font-size: 12px; font-weight: 500; color: var(--muted); }
        .tl-close { display: none; margin-left: auto; }
        .tl-section { margin-top: 18px; }
        .tl-section-title { margin-bottom: 6px !important; padding: 0 12px; font-size: 11px; font-weight: 600; letter-spacing: .06em; text-transform: uppercase; color: var(--muted); }
        .tl-nav { display: grid; gap: 2px; }
        .tl-nav a {
            position: relative;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 40px;
            padding: 0 12px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            border-radius: 10px;
            transition: color .15s, background .15s;
        }
        .tl-nav a:hover { color: var(--text); background: var(--surface-2); }
        .tl-nav a.active { color: var(--accent); background: var(--accent-soft); }
        .tl-nav a.active::before { content: ""; position: absolute; left: -16px; top: 8px; bottom: 8px; width: 3px; border-radius: 0 3px 3px 0; background: var(--accent); }
        .tl-footer { display: flex; align-items: center; gap: 12px; margin-top: auto; padding: 16px 4px 0; border-top: 1px solid var(--border); }

        .tl-topbar {
            position: sticky;
            top: 0;
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 64px;
            padding: 0 28px;
            background: color-mix(in srgb, var(--bg) 80%, transparent);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid var(--border);
        }
        .tl-title { font-weight: 600; }
        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .tl-menu-btn { display: none; }

        @media (max-width: 1023px) {
            .tl-layout { grid-template-columns: minmax(0, 1fr); }
            .tl-sidebar {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 50;
                width: min(300px, 86vw);
                transform: translateX(-100%);
                transition: transform .28s cubic-bezier(.2, .8, .2, 1);
                box-shadow: var(--shadow-lg);
            }
            .nav-open .tl-sidebar { transform: none; }
            .tl-menu-btn, .tl-close { display: inline-grid; }
            .tl-topbar { padding: 0 16px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-classic">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-brand">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                <div>{{ $tenant->name }}<small>Portal</small></div>
                <button type="button" class="tl-icon-btn tl-close" data-nav-close aria-label="Close menu"><x-icon name="x" /></button>
            </div>

            @if ($main = array_filter($groups, fn ($item) => ! $item['children']))
                <div class="tl-section">
                    <p class="tl-section-title">Main</p>
                    <nav class="tl-nav">
                        @foreach ($main as $item)
                            @include('tenant.layouts.partials.link')
                        @endforeach
                    </nav>
                </div>
            @endif

            @foreach ($groups as $group)
                @if ($group['children'])
                    <div class="tl-section">
                        <p class="tl-section-title">{{ $group['label'] }}</p>
                        <nav class="tl-nav">
                            @foreach ($group['children'] as $item)
                                @include('tenant.layouts.partials.link')
                            @endforeach
                        </nav>
                    </div>
                @endif
            @endforeach

            <div class="tl-footer">
                <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ ucfirst($user->role->value) }}</span></div>
                @include('tenant.layouts.partials.logout')
            </div>
        </aside>

        <div class="tl-backdrop" data-nav-close></div>

        <div>
            <header class="tl-topbar tl-chrome">
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-sidebar" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
                <span class="tl-title">@yield('title')</span>
                <div class="tl-actions">
                    @include('partials.theme-switch', ['action' => route('tenant.theme')])
                </div>
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    @include('partials.nav.scripts')
    @stack('scripts')
</body>
</html>
