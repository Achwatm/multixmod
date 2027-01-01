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
    @include('partials.favicon')
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/css/nav/base.css', 'resources/css/layouts/staff.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="staff-layout">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-brand">
                @include('partials.platform-logo', ['size' => 34])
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

            <div class="tl-footer tl-user-card">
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

    @stack('scripts')
</body>
</html>
