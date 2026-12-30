<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        body { background: radial-gradient(1200px 600px at 0% 0%, color-mix(in srgb, var(--accent) 10%, transparent), transparent 60%), var(--bg); background-attachment: fixed; }
        .tl-layout { display: grid; grid-template-columns: 288px minmax(0, 1fr); gap: 16px; min-height: 100vh; padding: 16px; }
        .tl-sidebar {
            position: sticky;
            top: 16px;
            height: calc(100vh - 32px);
            display: flex;
            flex-direction: column;
            gap: 14px;
            padding: 14px;
            overflow-y: auto;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 22px;
            box-shadow: var(--shadow);
        }
        .tl-head { display: flex; align-items: center; gap: 8px; }
        .tl-tenant { display: flex; flex: 1; align-items: center; gap: 12px; min-width: 0; padding: 8px; background: var(--surface-2); border: 1px solid var(--border); border-radius: 14px; }
        .tl-close { display: none; }
        .tl-group summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 6px 10px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
            list-style: none;
            cursor: pointer;
            border-radius: 8px;
        }
        .tl-group summary::-webkit-details-marker { display: none; }
        .tl-group summary:hover { color: var(--text); }
        .tl-group summary svg { transition: transform .2s; }
        .tl-group:not([open]) summary svg { transform: rotate(-90deg); }
        .tl-group nav { display: grid; gap: 2px; margin-top: 4px; }
        .tl-group a {
            display: flex;
            align-items: center;
            gap: 12px;
            height: 38px;
            padding: 0 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            border-radius: 10px;
            transition: color .15s, background .15s;
        }
        .tl-group a:hover { color: var(--text); background: var(--surface-2); }
        .tl-group a.active { color: var(--text); background: var(--surface-2); box-shadow: inset 0 0 0 1px var(--border); }
        .tl-group a.active svg { color: var(--accent); }
        .tl-user-row { display: flex; align-items: center; gap: 12px; margin-top: auto; padding: 4px; }

        .tl-main { display: flex; flex-direction: column; gap: 16px; min-width: 0; }
        .tl-topbar {
            position: sticky;
            top: 16px;
            z-index: 20;
            display: flex;
            align-items: center;
            gap: 12px;
            height: 60px;
            padding: 0 12px 0 20px;
            background: color-mix(in srgb, var(--surface) 85%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow);
        }
        .tl-crumbs { font-size: 14px; color: var(--muted); }
        .tl-crumbs strong { color: var(--text); }
        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .tl-menu-btn { display: none; }
        .tl-main .content { width: 100%; padding-top: 24px; }

        @media (max-width: 1023px) {
            .tl-layout { grid-template-columns: minmax(0, 1fr); padding: 12px; }
            .tl-sidebar {
                position: fixed;
                top: 12px;
                bottom: 12px;
                left: 12px;
                z-index: 50;
                width: min(320px, calc(100vw - 24px));
                height: auto;
                box-shadow: var(--shadow-lg);
                transform: translateX(calc(-100% - 24px));
                transition: transform .3s cubic-bezier(.2, .8, .2, 1);
            }
            .nav-open .tl-sidebar { transform: none; }
            .tl-menu-btn, .tl-close { display: inline-grid; }
            .tl-topbar { top: 12px; padding: 0 8px; }
            .tl-main .content { padding-left: 4px; padding-right: 4px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-floating">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-head">
                <div class="tl-tenant">
                    <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                    <div class="tl-user"><strong>{{ $tenant->name }}</strong><span>Portal</span></div>
                </div>
                <button type="button" class="tl-icon-btn tl-close" data-nav-close aria-label="Close menu"><x-icon name="x" /></button>
            </div>

            @if ($main = array_filter($groups, fn ($item) => ! $item['children']))
                <details class="tl-group" open>
                    <summary>Overview <x-icon name="chevron" class="tl-icon-sm" /></summary>
                    <nav>
                        @foreach ($main as $item)
                            @include('tenant.layouts.partials.link')
                        @endforeach
                    </nav>
                </details>
            @endif

            @foreach ($groups as $group)
                @if ($group['children'])
                    <details class="tl-group" open>
                        <summary>{{ $group['label'] }} <x-icon name="chevron" class="tl-icon-sm" /></summary>
                        <nav>
                            @foreach ($group['children'] as $item)
                                @include('tenant.layouts.partials.link')
                            @endforeach
                        </nav>
                    </details>
                @endif
            @endforeach

            <div class="tl-user-row">
                <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ $user->email }}</span></div>
                @include('tenant.layouts.partials.logout')
            </div>
        </aside>

        <div class="tl-backdrop" data-nav-close></div>

        <div class="tl-main">
            <header class="tl-topbar tl-chrome">
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-sidebar" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
                <div class="tl-crumbs">{{ $tenant->name }} / <strong>@yield('title')</strong></div>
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
