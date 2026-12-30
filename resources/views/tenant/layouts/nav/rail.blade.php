<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    <style>
        .tl-layout { display: grid; grid-template-columns: 76px minmax(0, 1fr); min-height: 100vh; transition: grid-template-columns .22s ease; }
        .tl-pinned .tl-layout { grid-template-columns: 248px minmax(0, 1fr); }
        .tl-rail { position: sticky; top: 0; z-index: 30; height: 100vh; }
        .tl-rail-inner {
            position: absolute;
            inset: 0 auto 0 0;
            width: 76px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            padding: 16px 14px;
            overflow: hidden;
            background: var(--surface);
            border-right: 1px solid var(--border);
            transition: width .22s ease, box-shadow .22s ease;
        }
        .tl-rail:hover .tl-rail-inner, .tl-rail:focus-within .tl-rail-inner, .tl-pinned .tl-rail-inner { width: 248px; }
        .tl-rail:hover .tl-rail-inner { box-shadow: var(--shadow-lg); }
        .tl-pinned .tl-rail:hover .tl-rail-inner { box-shadow: none; }
        .tl-rail .tl-label { opacity: 0; transition: opacity .15s; }
        .tl-rail:hover .tl-label, .tl-rail:focus-within .tl-label, .tl-pinned .tl-rail .tl-label { opacity: 1; }
        .tl-rail-brand { display: flex; align-items: center; gap: 14px; height: 48px; padding: 0 7px; margin-bottom: 12px; font-weight: 700; white-space: nowrap; }
        .tl-item {
            display: flex;
            align-items: center;
            gap: 14px;
            height: 44px;
            padding: 0 12px;
            font: inherit;
            font-size: 14px;
            font-weight: 500;
            white-space: nowrap;
            color: var(--muted);
            background: none;
            border: 0;
            border-radius: 12px;
            cursor: pointer;
            transition: color .15s, background .15s;
        }
        .tl-item:hover { color: var(--text); background: var(--surface-2); }
        .tl-item.active { color: #fff; background: linear-gradient(135deg, var(--accent), color-mix(in srgb, var(--accent) 70%, var(--accent-2))); box-shadow: 0 8px 20px -10px var(--accent); }
        .tl-sep { height: 1px; margin: 8px 6px; background: var(--border); }
        .tl-rail-bottom { display: grid; gap: 4px; margin-top: auto; }
        .tl-pinned [data-pin] { color: var(--accent); }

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
        .tl-mobile-brand { display: none; align-items: center; gap: 10px; font-weight: 700; }
        .tl-actions { display: flex; align-items: center; gap: 12px; margin-left: auto; }
        .tl-mobile-only { display: none; }
        .tl-tabbar, .tl-sheet { display: none; }

        @media (max-width: 767px) {
            .tl-layout, .tl-pinned .tl-layout { grid-template-columns: minmax(0, 1fr); }
            .tl-rail, .tl-title { display: none; }
            .tl-topbar { padding: 0 12px 0 16px; }
            .tl-mobile-brand { display: flex; }
            .tl-mobile-only { display: inline-flex; }
            .tl-rail-layout .content { padding-bottom: 120px; }

            .tl-tabbar {
                position: fixed;
                inset: auto 0 0 0;
                z-index: 45;
                display: grid;
                grid-auto-columns: 1fr;
                grid-auto-flow: column;
                padding: 8px 8px calc(8px + env(safe-area-inset-bottom));
                background: color-mix(in srgb, var(--surface) 88%, transparent);
                backdrop-filter: blur(16px);
                -webkit-backdrop-filter: blur(16px);
                border-top: 1px solid var(--border);
            }
            .tl-tab { display: grid; justify-items: center; gap: 2px; padding: 6px 0; font: inherit; font-size: 11px; font-weight: 600; color: var(--muted); background: none; border: 0; border-radius: 12px; cursor: pointer; }
            .tl-tab.active { color: var(--accent); }

            .tl-sheet {
                position: fixed;
                inset: auto 0 0 0;
                z-index: 50;
                display: block;
                padding: 12px 16px calc(24px + env(safe-area-inset-bottom));
                background: var(--surface);
                border-top: 1px solid var(--border);
                border-radius: 22px 22px 0 0;
                box-shadow: var(--shadow-lg);
                transform: translateY(105%);
                transition: transform .3s cubic-bezier(.2, .8, .2, 1);
            }
            .nav-open .tl-sheet { transform: none; }
            .tl-sheet-handle { width: 40px; height: 4px; margin: 0 auto 16px; border-radius: 4px; background: var(--border); }
            .tl-sheet-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
            .tl-sheet-grid a { display: grid; justify-items: center; gap: 8px; padding: 16px 8px; font-size: 13px; font-weight: 500; color: var(--muted); background: var(--surface-2); border-radius: 14px; }
        }
    </style>
    @stack('styles')
</head>
<body class="tl-rail-layout">
    @php($tabs = count($links) > 5 ? array_slice($links, 0, 4) : $links)
    @php($more = count($links) > 5 ? array_slice($links, 4) : [])

    <div class="tl-layout">
        <aside class="tl-rail tl-chrome" aria-label="Main navigation">
            <div class="tl-rail-inner">
                <div class="tl-rail-brand"><span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span><span class="tl-label">{{ $tenant->name }}</span></div>

                @foreach ($groups as $group)
                    @if (! $loop->first)
                        <div class="tl-sep"></div>
                    @endif
                    @foreach ($group['children'] ?: [$group] as $item)
                        @include('tenant.layouts.partials.link', ['class' => 'tl-item'])
                    @endforeach
                @endforeach

                <div class="tl-rail-bottom">
                    <button type="button" class="tl-item" data-pin aria-pressed="false" title="Pin sidebar"><x-icon name="pin" /><span class="tl-label" data-pin-label>Pin sidebar</span></button>
                    <div class="tl-item" title="{{ $user->name }}"><span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><span class="tl-label">{{ $user->name }}</span></div>
                    @include('tenant.layouts.partials.logout', ['class' => 'tl-item', 'label' => 'Log out'])
                </div>
            </div>
        </aside>

        <div>
            <header class="tl-topbar tl-chrome">
                <span class="tl-mobile-brand"><span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span> {{ $tenant->name }}</span>
                <span class="tl-title">@yield('title')</span>
                <div class="tl-actions">
                    @include('partials.theme-switch', ['action' => route('tenant.theme')])
                    <span class="tl-mobile-only">@include('tenant.layouts.partials.logout')</span>
                </div>
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <nav class="tl-tabbar tl-chrome" aria-label="Main navigation">
        @foreach ($tabs as $item)
            @include('tenant.layouts.partials.link', ['class' => 'tl-tab'])
        @endforeach
        @if ($more)
            <button type="button" class="tl-tab" data-nav-toggle aria-controls="tl-sheet" aria-expanded="false"><x-icon name="more" />More</button>
        @endif
    </nav>

    @if ($more)
        <div class="tl-backdrop" data-nav-close></div>
        <div class="tl-sheet tl-chrome" id="tl-sheet" role="dialog" aria-label="More">
            <div class="tl-sheet-handle"></div>
            <div class="tl-sheet-grid">
                @foreach ($more as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </div>
        </div>
    @endif

    @include('partials.nav.scripts')
    <script>
        (() => {
            const button = document.querySelector('[data-pin]');
            const apply = (pinned) => {
                document.body.classList.toggle('tl-pinned', pinned);
                button.setAttribute('aria-pressed', pinned);
                document.querySelector('[data-pin-label]').textContent = pinned ? 'Unpin sidebar' : 'Pin sidebar';
            };
            let pinned = false;
            try { pinned = localStorage.getItem('tl-rail-pinned') === '1'; } catch {}
            apply(pinned);
            button.addEventListener('click', () => {
                pinned = ! pinned;
                apply(pinned);
                try { localStorage.setItem('tl-rail-pinned', pinned ? '1' : '0'); } catch {}
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
