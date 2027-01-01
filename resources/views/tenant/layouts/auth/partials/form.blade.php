<div class="auth-main">
    <div class="auth-theme">@include('partials.theme-switch', ['action' => null])</div>
    <a class="guest-brand" href="{{ route($tenant->hasLandingPage() ? 'tenant.home' : 'tenant.login') }}">
        <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
        {{ $tenant->name }}
    </a>

    <div class="guest-inner">
        <div class="card auth-card">
            <span class="auth-card-icon"><x-icon :name="$cardIcon" class="auth-card-svg" /></span>
            @yield('content')
        </div>
    </div>

    @if ($tenant->hasLandingPage())
        <div class="guest-footer">
            <a href="{{ route('tenant.home') }}">&larr; Back to {{ $tenant->name }}</a>
        </div>
    @endif
</div>
