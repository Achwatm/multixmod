<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    @include('tenant.layouts.partials.head')
    @vite('resources/css/layouts/rail.css')
    @stack('styles')
</head>
<body class="tl-rail-layout">
    {{-- Restores the pinned state before the first paint, so the rail doesn't animate on every page load. --}}
    <script>try { localStorage.getItem('tl-rail-pinned') === '1' && document.body.classList.add('tl-pinned'); } catch {}</script>
    @php($tabs = count($links) > 5 ? array_slice($links, 0, 4) : $links)
    @php($more = count($links) > 5 ? array_slice($links, 4) : [])

    <div class="tl-layout">
        <aside class="tl-rail tl-chrome" aria-label="Main navigation">
            <div class="tl-rail-inner">
                <div class="tl-rail-brand"><span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span><span class="tl-label">{{ $tenant->name }}</span></div>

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

                <div class="tl-rail-bottom">
                    <button type="button" class="tl-item" data-pin aria-pressed="false" title="Pin sidebar"><x-icon name="pin" /><span class="tl-label" data-pin-label>Pin sidebar</span></button>
                    <div class="tl-item" title="{{ $user->name }}"><span class="avatar">{{ mb_strtoupper(mb_substr($user->name, 0, 1)) }}</span><span class="tl-label">{{ $user->name }}</span></div>
                    @include('tenant.layouts.partials.logout', ['class' => 'tl-item', 'label' => 'Log out'])
                </div>
            </div>
        </aside>

        <div>
            <header class="tl-topbar tl-chrome">
                <span class="tl-mobile-brand"><span class="logo-mark"><x-tenant-initial :tenant="$tenant" /></span> {{ $tenant->name }}</span>
                <span class="tl-title">@yield('title')</span>
                <div class="tl-actions">
                    @include('tenant.layouts.partials.messages')
                    @include('tenant.layouts.partials.cart')
                    @include('partials.theme-switch', ['action' => route('tenant.theme')])
                    <span class="tl-mobile-only">@include('tenant.layouts.partials.logout')</span>
                </div>
            </header>
            <main class="content">
                @yield('content')
            </main>
        </div>
    </div>

    <nav class="tl-tabbar tl-chrome" aria-label="Main navigation">
        @foreach ($tabs as $item)
            @include('tenant.layouts.partials.link', ['class' => 'tl-tab'])
        @endforeach
        @if ($more)
            <button type="button" class="tl-tab" data-nav-toggle aria-controls="tl-sheet" aria-expanded="false"><x-icon name="more" />More</button>
        @endif
    </nav>

    @if ($more)
        <div class="tl-backdrop" data-nav-close></div>
        <div class="tl-sheet tl-chrome" id="tl-sheet" role="dialog" aria-label="More">
            <div class="tl-sheet-handle"></div>
            <div class="tl-sheet-grid">
                @foreach ($more as $item)
                    @include('tenant.layouts.partials.link')
                @endforeach
            </div>
        </div>
    @endif

    @stack('scripts')
</body>
</html>
