<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/pill.css')
    @stack('styles')
</head>
<body class="tl-pill-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-header-inner">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span> {{ $tenant->name }}</a>
            <nav class="tl-pill-nav" aria-label="Main navigation">
                @foreach ($links as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </nav>
            <div class="tl-actions">
                @include('tenant.layouts.partials.messages')
                @include('tenant.layouts.partials.cart')
                @include('partials.theme-switch', ['action' => route('tenant.theme')])
                @include('tenant.layouts.partials.logout')
            </div>
        </div>
    </header>

    <main class="content">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
