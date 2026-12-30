<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-header {
            position: sticky;
            top: 0;
            z-index: 45;
            background: color-mix(in srgb, var(--surface) 88%, transparent);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--border);
        }
        .tl-header-inner { position: relative; display: flex; align-items: center; gap: 24px; max-width: 1280px; height: 64px; margin: 0 auto; padding: 0 24px; }
        .tl-brand { display: flex; align-items: center; gap: 10px; font-weight: 700; }
        .tl-menu { display: flex; align-items: center; gap: 2px; }
        .tl-menu > a, .tl-trigger {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            height: 38px;
            padding: 0 12px;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            background: none;
            border: 0;
            border-radius: 9px;
            cursor: pointer;
        }
        .tl-menu > a svg { display: none; }
        .tl-menu > a:hover, .tl-trigger:hover, .tl-trigger[aria-expanded="true"] { color: var(--text); background: var(--surface-2); }
        .tl-menu > a.active, .tl-trigger.active { color: var(--accent); }
        .tl-trigger svg { transition: transform .2s; }
        .tl-trigger[aria-expanded="true"] svg { transform: rotate(180deg); }

        .tl-mega {
            position: absolute;
            top: 60px;
            left: 24px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
            gap: 8px;
            width: min(760px, calc(100% - 48px));
            padding: 14px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            box-shadow: var(--shadow-lg);
            opacity: 0;
            transform: translateY(-6px);
            pointer-events: none;
            transition: opacity .18s, transform .18s;
        }
        .tl-mega.open { opacity: 1; transform: none; pointer-events: auto; }
        .tl-mega a { display: flex; gap: 12px; padding: 12px; border-radius: 12px; }
        .tl-mega a:hover, .tl-mega a.active { background: var(--surface-2); }
        .tl-mega .tl-ico { display: grid; place-items: center; flex-shrink: 0; width: 38px; height: 38px; color: var(--accent); background: var(--accent-soft); border-radius: 10px; }
        .tl-mega strong { display: block; font-size: 14px; }
        .tl-mega span { font-size: 13px; color: var(--muted); }

        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .tl-menu-btn { display: none; }

        .tl-mobile-menu {
            position: fixed;
            inset: 64px 0 0 0;
            z-index: 44;
            display: none;
            padding: 12px 16px 32px;
            overflow-y: auto;
            background: var(--surface);
            transform: translateY(-8px);
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s, transform .2s;
        }
        .nav-open .tl-mobile-menu { transform: none; opacity: 1; pointer-events: auto; }
        .tl-mobile-menu > a, .tl-mobile-menu summary { display: flex; align-items: center; gap: 12px; height: 50px; padding: 0 12px; font-size: 16px; font-weight: 600; border-radius: 10px; cursor: pointer; list-style: none; }
        .tl-mobile-menu summary::-webkit-details-marker { display: none; }
        .tl-mobile-menu summary .tl-chevron { margin-left: auto; color: var(--muted); transition: transform .2s; }
        .tl-mobile-menu details[open] summary .tl-chevron { transform: rotate(180deg); }
        .tl-mobile-menu details a { display: flex; align-items: center; gap: 12px; padding: 10px 12px 10px 44px; color: var(--muted); }
        .tl-mobile-menu details a svg { display: none; }
        .tl-mobile-menu a.active { color: var(--accent); }
        .tl-mobile-menu > a.active { background: var(--accent-soft); }
        .tl-mobile-user { display: flex; align-items: center; gap: 12px; padding: 14px 12px 0; margin-top: 10px; border-top: 1px solid var(--border); }

        @media (max-width: 899px) {
            .tl-menu, .tl-mega, .tl-desktop-only { display: none; }
            .tl-menu-btn { display: inline-grid; }
            .tl-mobile-menu { display: block; }
            .tl-header-inner { padding: 0 12px 0 16px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-mega-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-header-inner">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span> {{ $tenant->name }}</a>
            <nav class="tl-menu" aria-label="Main navigation">
                @foreach ($groups as $group)
                    @if ($group['children'])
                        <button type="button" @class(['tl-trigger', 'active' => $group['active']]) data-mega aria-expanded="false" aria-controls="tl-mega-{{ $group['key'] }}">{{ $group['label'] }} <x-icon name="chevron" class="tl-icon-sm" /></button>
                    @else
                        @include('tenant.layouts.partials.link', ['item' => $group])
                    @endif
                @endforeach
            </nav>
            <div class="tl-actions">
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                <span class="avatar tl-desktop-only" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <span class="tl-desktop-only">@include('tenant.layouts.partials.logout')</span>
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-mobile-menu" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
            </div>

            @foreach ($groups as $group)
                @if ($group['children'])
                    <div class="tl-mega" id="tl-mega-{{ $group['key'] }}">
                        @foreach ($group['children'] as $item)
                            <a href="{{ $item['url'] }}" @class(['active' => $item['active']]) @if ($item['active']) aria-current="page" @endif>
                                <span class="tl-ico"><x-icon :name="$item['icon']" /></span>
                                <div><strong>{{ $item['label'] }}</strong><span>{{ $item['description'] ?? '' }}</span></div>
                            </a>
                        @endforeach
                    </div>
                @endif
            @endforeach
        </div>
    </header>

    <div class="tl-backdrop" data-nav-close></div>
    <nav class="tl-mobile-menu tl-chrome" id="tl-mobile-menu" aria-label="Main navigation">
        @foreach ($groups as $group)
            @if ($group['children'])
                <details @if ($group['active']) open @endif>
                    <summary><x-icon :name="$group['icon']" /> {{ $group['label'] }} <x-icon name="chevron" class="tl-icon-sm tl-chevron" /></summary>
                    @foreach ($group['children'] as $item)
                        @include('tenant.layouts.partials.link')
                    @endforeach
                </details>
            @else
                @include('tenant.layouts.partials.link', ['item' => $group])
            @endif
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
    <script>
        (() => {
            const triggers = document.querySelectorAll('[data-mega]');
            const panelOf = (trigger) => document.getElementById(trigger.getAttribute('aria-controls'));
            const close = () => triggers.forEach((t) => { t.setAttribute('aria-expanded', 'false'); panelOf(t).classList.remove('open'); });
            const open = (trigger) => { close(); trigger.setAttribute('aria-expanded', 'true'); panelOf(trigger).classList.add('open'); };

            triggers.forEach((t) => {
                t.addEventListener('click', () => (t.getAttribute('aria-expanded') === 'true' ? close() : open(t)));
                t.addEventListener('mouseenter', () => matchMedia('(hover: hover)').matches && open(t));
            });
            document.querySelector('.tl-header').addEventListener('mouseleave', close);
            document.addEventListener('click', (e) => { if (! e.target.closest('[data-mega], .tl-mega')) close(); });
            document.addEventListener('keydown', (e) => e.key === 'Escape' && close());
        })();
    </script>
    @stack('scripts')
</body>
</html>
