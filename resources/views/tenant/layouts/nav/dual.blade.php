<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-layout { display: grid; grid-template-columns: 72px 248px minmax(0, 1fr); min-height: 100vh; }
        .tl-nav-wrap { display: contents; }
        .tl-rail {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
            padding: 16px 0;
            background: var(--surface-2);
            border-right: 1px solid var(--border);
        }
        .tl-rail .logo-mark { margin-bottom: 14px; }
        .tl-rail-btn {
            display: grid;
            place-items: center;
            width: 44px;
            height: 44px;
            padding: 0;
            color: var(--muted);
            background: none;
            border: 0;
            border-radius: 12px;
            cursor: pointer;
            transition: color .15s, background .15s;
        }
        .tl-rail-btn:hover { color: var(--text); background: var(--surface); }
        .tl-rail-btn[aria-selected="true"] { color: var(--accent); background: var(--surface); box-shadow: var(--shadow); }
        .tl-rail-bottom { display: grid; gap: 6px; justify-items: center; margin-top: auto; }

        .tl-panel {
            position: sticky;
            top: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            gap: 10px;
            padding: 18px 14px;
            overflow-y: auto;
            background: var(--surface);
            border-right: 1px solid var(--border);
        }
        .tl-panel-head { display: flex; align-items: center; justify-content: space-between; height: 34px; padding: 0 6px; }
        .tl-panel-head strong { font-size: 17px; }
        .tl-close { display: none; }
        .tl-section[hidden] { display: none; }
        .tl-section nav { display: grid; gap: 2px; }
        .tl-section a {
            display: flex;
            align-items: center;
            gap: 10px;
            height: 38px;
            padding: 0 10px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            border-radius: 9px;
        }
        .tl-section a:hover { color: var(--text); background: var(--surface-2); }
        .tl-section a.active { color: var(--accent); background: var(--accent-soft); }
        .tl-section-desc { padding: 0 10px 8px; font-size: 13px; color: var(--muted); }
        .tl-panel-user { display: flex; align-items: center; gap: 10px; margin-top: auto; padding: 10px 6px 0; border-top: 1px solid var(--border); }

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
        .tl-crumbs { font-size: 14px; color: var(--muted); }
        .tl-crumbs strong { color: var(--text); }
        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .tl-menu-btn { display: none; }

        @media (max-width: 1023px) {
            .tl-layout { grid-template-columns: minmax(0, 1fr); }
            .tl-nav-wrap {
                position: fixed;
                inset: 0 auto 0 0;
                z-index: 50;
                display: flex;
                width: min(320px, 92vw);
                transform: translateX(-100%);
                transition: transform .28s cubic-bezier(.2, .8, .2, 1);
                box-shadow: var(--shadow-lg);
            }
            .nav-open .tl-nav-wrap { transform: none; }
            .tl-rail, .tl-panel { position: static; height: 100%; }
            .tl-panel { flex: 1; min-width: 0; }
            .tl-menu-btn, .tl-close { display: inline-grid; }
            .tl-topbar { padding: 0 16px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-dual">
    @php($current = collect($groups)->firstWhere('active', true) ?? $groups[0])

    <div class="tl-layout">
        <div class="tl-nav-wrap tl-chrome" id="tl-sidebar">
            <nav class="tl-rail" aria-label="Sections" role="tablist">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                @foreach ($groups as $group)
                    <button type="button" class="tl-rail-btn" role="tab" data-section="{{ $group['key'] }}" aria-selected="{{ $group['key'] === $current['key'] ? 'true' : 'false' }}" aria-controls="tl-section-{{ $group['key'] }}" title="{{ $group['label'] }}"><x-icon :name="$group['icon']" /></button>
                @endforeach
                <div class="tl-rail-bottom">
                    <span class="avatar" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                </div>
            </nav>

            <aside class="tl-panel" aria-label="Section navigation">
                @foreach ($groups as $group)
                    <div class="tl-section" id="tl-section-{{ $group['key'] }}" role="tabpanel" @if ($group['key'] !== $current['key']) hidden @endif>
                        <div class="tl-panel-head">
                            <strong>{{ $group['label'] }}</strong>
                            @if ($loop->first)
                                <button type="button" class="tl-icon-btn tl-close" data-nav-close aria-label="Close menu"><x-icon name="x" /></button>
                            @endif
                        </div>
                        @if (! empty($group['description']))
                            <p class="tl-section-desc">{{ $group['description'] }}</p>
                        @endif
                        <nav>
                            @foreach ($group['children'] ?: [$group] as $item)
                                @include('tenant.layouts.partials.link')
                            @endforeach
                        </nav>
                    </div>
                @endforeach

                <div class="tl-panel-user">
                    <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ ucfirst($user->role->value) }}</span></div>
                    @include('tenant.layouts.partials.logout')
                </div>
            </aside>
        </div>

        <div class="tl-backdrop" data-nav-close></div>

        <div>
            <header class="tl-topbar tl-chrome">
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-sidebar" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
                <div class="tl-crumbs">{{ $current['label'] }} / <strong>@yield('title')</strong></div>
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
            const close = document.querySelector('.tl-close');
            document.querySelectorAll('[data-section]').forEach((button) => button.addEventListener('click', () => {
                document.querySelectorAll('[data-section]').forEach((b) => b.setAttribute('aria-selected', b === button));
                document.querySelectorAll('.tl-section').forEach((section) => {
                    section.hidden = section.id !== button.getAttribute('aria-controls');
                    if (! section.hidden) section.querySelector('.tl-panel-head').append(close);
                });
            }));
        })();
    </script>
    @stack('scripts')
</body>
</html>
