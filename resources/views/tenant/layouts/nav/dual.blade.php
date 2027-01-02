<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/dual.css')
    @stack('styles')
</head>
<body class="tl-dual">
    @php($current = collect($groups)->firstWhere('active', true) ?? $groups[0])

    <div class="tl-layout">
        <div class="tl-nav-wrap tl-chrome" id="tl-sidebar">
            <nav class="tl-rail" aria-label="Sections" role="tablist">
                <span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span>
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

                <div class="tl-panel-user tl-user-card">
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
