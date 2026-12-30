@php($staff = auth('staff')->user())
@php($sections = [
    'Main' => [
        ['label' => 'Dashboard', 'icon' => 'home', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
        ['label' => 'Tenants', 'icon' => 'building', 'route' => 'admin.tenants.index', 'active' => 'admin.tenants.*'],
        ['label' => 'Themes', 'icon' => 'palette', 'route' => 'admin.themes.index', 'active' => 'admin.themes.*'],
        ['label' => 'Modules', 'icon' => 'puzzle', 'route' => 'admin.modules.index', 'active' => 'admin.modules.*'],
        ['label' => 'Staff', 'icon' => 'users', 'route' => 'admin.staff.index', 'active' => 'admin.staff.*'],
    ],
    'Account' => [
        ['label' => 'Security', 'icon' => 'shield', 'route' => 'admin.security', 'active' => 'admin.security'],
    ],
])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ config('app.name') }} Staff</title>
    @include('partials.app-styles')
    @include('partials.nav.base-styles')
    <style>
        .tl-layout { display: grid; grid-template-columns: 264px minmax(0, 1fr); min-height: 100vh; }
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
                width: min(290px, 86vw);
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
<body class="staff-layout">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-brand">
                <span class="logo-mark"><x-icon name="layers" class="tl-icon-sm" /></span>
                <a href="{{ route('admin.dashboard') }}">{{ config('app.name') }}<small>Staff</small></a>
                <button type="button" class="tl-icon-btn tl-close" data-nav-close aria-label="Close menu"><x-icon name="x" /></button>
            </div>

            @foreach ($sections as $title => $items)
                <div class="tl-section">
                    <p class="tl-section-title">{{ $title }}</p>
                    <nav class="tl-nav">
                        @foreach ($items as $item)
                            @php($active = request()->routeIs($item['active']))
                            <a href="{{ route($item['route']) }}" @class(['active' => $active]) @if ($active) aria-current="page" @endif><x-icon :name="$item['icon']" /> {{ $item['label'] }}</a>
                        @endforeach
                    </nav>
                </div>
            @endforeach

            <div class="tl-footer">
                <span class="avatar">{{ mb_strtoupper(mb_substr($staff->name, 0, 1)) }}</span>
                <div class="tl-user"><strong>{{ $staff->name }}</strong><span>{{ ucfirst($staff->role->value) }}</span></div>
                <form method="POST" action="{{ route('logout') }}" class="tl-inline-form">
                    @csrf
                    <button type="submit" class="tl-icon-btn" aria-label="Log out" title="Log out"><x-icon name="logout" class="tl-icon-sm" /></button>
                </form>
            </div>
        </aside>

        <div class="tl-backdrop" data-nav-close></div>

        <div>
            <header class="tl-topbar tl-chrome">
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-sidebar" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
                <span class="tl-title">@yield('title')</span>
                <div class="tl-actions">
                    @include('partials.theme-switch', ['action' => route('admin.theme')])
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
