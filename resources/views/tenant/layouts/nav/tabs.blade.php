<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/tabs.css')
    @stack('styles')
</head>
<body class="tl-tabs-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-row tl-row-top">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span> {{ $tenant->name }}</a>
            <span class="tl-slash">/</span>
            <span class="tl-page">@yield('title')</span>
            <div class="tl-actions">
                @include('tenant.layouts.partials.messages')
                @include('tenant.layouts.partials.cart')
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                <span class="avatar tl-desktop-only" title="{{ $user->name }}">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                @include('tenant.layouts.partials.logout')
            </div>
        </div>
        <div class="tl-row">
            <nav class="tl-tabs" aria-label="Main navigation">
                @foreach ($links as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </nav>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
