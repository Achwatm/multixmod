<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/topbar.css')
    @stack('styles')
</head>
<body class="tl-topbar-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-header-inner">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span> {{ $tenant->name }}</a>
            <nav class="tl-links" aria-label="Main navigation">
                @foreach ($links as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </nav>
            <div class="tl-actions">
                @include('tenant.layouts.partials.messages')
                @include('tenant.layouts.partials.cart')
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                <span class="avatar tl-desktop-only" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                <span class="tl-desktop-only">@include('tenant.layouts.partials.logout')</span>
                <button type="button" class="tl-icon-btn tl-menu-btn" data-nav-toggle aria-controls="tl-mobile-menu" aria-expanded="false" aria-label="Open menu"><x-icon name="menu" /></button>
            </div>
        </div>
    </header>

    <div class="tl-backdrop" data-nav-close></div>
    <nav class="tl-mobile-menu tl-chrome" id="tl-mobile-menu" aria-label="Main navigation">
        @foreach ($links as $item)
            @include('tenant.layouts.partials.link')
        @endforeach
        <div class="tl-mobile-user tl-user-card">
            <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
            <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ ucfirst($user->role->value) }}</span></div>
            @include('tenant.layouts.partials.logout')
        </div>
    </nav>

    <main class="content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
