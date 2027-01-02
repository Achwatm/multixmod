<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/classic.css')
    @stack('styles')
</head>
<body class="tl-classic">
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-brand">
                <span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span>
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

            <div class="tl-footer tl-user-card">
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
