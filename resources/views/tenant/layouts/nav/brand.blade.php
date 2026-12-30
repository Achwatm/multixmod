<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-layout { display: grid; grid-template-columns: 260px minmax(0, 1fr); min-height: 100vh; transition: grid-template-columns .22s ease; }
        .tl-sidebar {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 18px 14px;
            overflow: hidden auto;
            color: #fff;
            background:
                radial-gradient(400px 300px at 0% 0%, rgba(255, 255, 255, .14), transparent 60%),
                linear-gradient(180deg, color-mix(in srgb, var(--accent) 78%, #000), color-mix(in srgb, var(--accent-2) 55%, #000));
        }
        .tl-brand { display: flex; align-items: center; gap: 12px; height: 44px; padding: 0 6px; margin-bottom: 14px; font-weight: 700; white-space: nowrap; }
        .tl-brand .logo-mark { color: var(--accent); background: #fff; box-shadow: none; }
        .tl-close { display: none; margin-left: auto; color: rgba(255, 255, 255, .8); }
        .tl-close:hover { color: #fff; background: rgba(255, 255, 255, .12); }
        .tl-item {
            display: flex;
            align-items: center;
            gap: 14px;
            height: 44px;
            padding: 0 14px;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            color: rgba(255, 255, 255, .78);
            background: none;
            border: 0;
            border-radius: 12px;
            cursor: pointer;
            transition: background .15s, color .15s;
        }
        .tl-item:hover { color: #fff; background: rgba(255, 255, 255, .1); }
        .tl-item.active { color: #fff; background: rgba(255, 255, 255, .18); box-shadow: inset 0 0 0 1px rgba(255, 255, 255, .18); }
        .tl-sep { height: 1px; margin: 10px 8px; background: rgba(255, 255, 255, .16); }
        .tl-bottom { display: grid; gap: 4px; margin-top: auto; }
        .tl-me { display: flex; align-items: center; gap: 12px; padding: 10px 6px 0; margin-top: 8px; white-space: nowrap; border-top: 1px solid rgba(255, 255, 255, .16); }
        .tl-me .avatar { color: var(--accent); background: #fff; }
        .tl-me .tl-user span { color: rgba(255, 255, 255, .75); }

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

        @media (min-width: 1024px) {
            .tl-collapsed .tl-layout { grid-template-columns: 84px minmax(0, 1fr); }
            .tl-collapsed .tl-sidebar .tl-label, .tl-collapsed .tl-me .tl-user { display: none; }
            .tl-collapsed .tl-item { justify-content: center; padding: 0; }
            .tl-collapsed .tl-brand, .tl-collapsed .tl-me { justify-content: center; padding-left: 0; padding-right: 0; }
            .tl-collapsed [data-collapse] svg { transform: rotate(180deg); }
        }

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
            [data-collapse] { display: none; }
            .tl-menu-btn, .tl-close { display: inline-grid; }
            .tl-topbar { padding: 0 16px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-brand-layout">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-brand">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span><span class="tl-label">{{ $tenant->name }}</span>
                <button type="button" class="tl-icon-btn tl-close" data-nav-close aria-label="Close menu"><x-icon name="x" /></button>
            </div>

            @foreach ($groups as $group)
                @if (! $loop->first)
                    <div class="tl-sep"></div>
                @endif
                @foreach ($group['children'] ?: [$group] as $item)
                    @include('tenant.layouts.partials.link', ['class' => 'tl-item'])
                @endforeach
            @endforeach

            <div class="tl-bottom">
                <button type="button" class="tl-item" data-collapse aria-pressed="false" title="Collapse sidebar"><x-icon name="collapse" /><span class="tl-label">Collapse</span></button>
                @include('tenant.layouts.partials.logout', ['class' => 'tl-item', 'label' => 'Log out'])
                <div class="tl-me">
                    <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ ucfirst($user->role->value) }}</span></div>
                </div>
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
    <script>
        (() => {
            const button = document.querySelector('[data-collapse]');
            const apply = (collapsed) => {
                document.body.classList.toggle('tl-collapsed', collapsed);
                button.setAttribute('aria-pressed', collapsed);
                button.title = collapsed ? 'Expand sidebar' : 'Collapse sidebar';
            };
            let collapsed = false;
            try { collapsed = localStorage.getItem('tl-brand-collapsed') === '1'; } catch {}
            apply(collapsed);
            button.addEventListener('click', () => {
                collapsed = ! collapsed;
                apply(collapsed);
                try { localStorage.setItem('tl-brand-collapsed', collapsed ? '1' : '0'); } catch {}
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
