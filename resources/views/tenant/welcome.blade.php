<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>{{ $tenant->name }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">

    @include('partials.landing-styles')
    @include('partials.tenant-theme')
</head>
<body>
    @php($accountUrl = auth('web')->check() ? route('tenant.dashboard') : route('tenant.login'))
    @php($accountLabel = auth('web')->check() ? 'Open dashboard' : 'Sign in')

    <nav class="nav">
        <div class="wrap">
            <a href="/" class="logo">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                {{ $tenant->name }}
            </a>

            <div class="nav-links">
                <a href="{{ $accountUrl }}" class="btn btn-ghost">{{ $accountLabel }}</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="wrap">
            <span class="pill"><span class="pill-dot"></span> {{ $tenant->name }} portal</span>

            <h1>Welcome to <span class="gradient-text">{{ $tenant->name }}</span></h1>

            <p>
                This is the private portal of {{ $tenant->name }}. Employees and clients sign in here
                to access their account and everything shared with them.
            </p>

            <div class="hero-actions">
                <a href="{{ $accountUrl }}" class="btn btn-primary btn-lg">
                    {{ $accountLabel }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>
    </header>

    <main>
        <section>
            <div class="wrap">
                <div class="cards">
                    <div class="card">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
                        </div>
                        <h3>For employees</h3>
                        <p>Work with your team and the clients of {{ $tenant->name }} in one place.</p>
                    </div>

                    <div class="card">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        </div>
                        <h3>For clients</h3>
                        <p>See your account and everything {{ $tenant->name }} shares with you.</p>
                    </div>

                    <div class="card">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        </div>
                        <h3>Private by design</h3>
                        <p>{{ $tenant->name }} has its own isolated database. Your data is never shared with other organisations.</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <span>&copy; {{ date('Y') }} {{ $tenant->name }}</span>
            <span>Powered by {{ config('app.name') }}</span>
        </div>
    </footer>
</body>
</html>
