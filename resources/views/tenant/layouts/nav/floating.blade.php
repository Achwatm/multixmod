<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/floating.css')
    @stack('styles')
</head>
<body class="tl-floating">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-head">
                <div class="tl-tenant">
                    <span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span>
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

            <div class="tl-user-row tl-user-card">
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
                    @include('tenant.layouts.partials.messages')
                    @include('tenant.layouts.partials.cart')
                    @include('partials.theme-switch', ['action' => route('tenant.theme')])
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
