<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/mega.css')
    @stack('styles')
</head>
<body class="tl-mega-layout">
    <header class="tl-header tl-chrome">
        <div class="tl-header-inner">
            <a href="{{ route('tenant.dashboard') }}" class="tl-brand"><span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span> {{ $tenant->name }}</a>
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
                @include('tenant.layouts.partials.messages')
                @include('tenant.layouts.partials.cart')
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
