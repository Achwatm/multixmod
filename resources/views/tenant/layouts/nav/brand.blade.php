<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/brand.css')
    @stack('styles')
</head>
<body class="tl-brand-layout">
    {{-- Restores the collapsed state before the first paint, so the sidebar doesn't animate on every page load. --}}
    <script>try { localStorage.getItem('tl-brand-collapsed') === '1' && document.body.classList.add('tl-collapsed'); } catch {}</script>
    <div class="tl-layout">
        <aside class="tl-sidebar tl-chrome" id="tl-sidebar" aria-label="Main navigation">
            <div class="tl-brand">
                <span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span><span class="tl-label">{{ $tenant->name }}</span>
                <button type="button" class="tl-icon-btn tl-close" data-nav-close aria-label="Close menu"><x-icon name="x" /></button>
            </div>

            @php($afterGroup = false)
            @foreach ($groups as $group)
                @if (! $loop->first && ($group['children'] || $afterGroup))
                    <div class="tl-sep"></div>
                @endif
                @php($afterGroup = (bool) $group['children'])
                @foreach ($group['children'] ?: [$group] as $item)
                    @include('tenant.layouts.partials.link', ['class' => 'tl-item'])
                @endforeach
            @endforeach

            <div class="tl-bottom">
                <button type="button" class="tl-item" data-collapse aria-pressed="false" title="Collapse sidebar"><x-icon name="collapse" /><span class="tl-label">Collapse</span></button>
                @include('tenant.layouts.partials.logout', ['class' => 'tl-item', 'label' => 'Log out'])
                <div class="tl-me">
                    <span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span>
                    <div class="tl-user"><strong>{{ $user->name }}</strong><span>{{ ucfirst($user->role->value) }}</span></div>
                </div>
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
