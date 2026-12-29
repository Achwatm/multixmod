<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">

    @include('partials.landing-styles')
</head>
<body>
    @php($staffUrl = auth('staff')->check() ? route('admin.dashboard') : route('login'))
    @php($staffLabel = auth('staff')->check() ? 'Open dashboard' : 'Staff log in')

    <nav class="nav">
        <div class="wrap">
            <a href="/" class="logo">
                <span class="logo-mark">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                </span>
                {{ config('app.name') }}
            </a>

            <div class="nav-links">
                <a href="#tenants">Example tenants</a>
                <a href="#how-it-works">How it works</a>
                <a href="#features">Features</a>
                <a href="{{ $staffUrl }}" class="btn btn-ghost">{{ $staffLabel }}</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="wrap">
            <span class="pill"><span class="pill-dot"></span> Multi-tenant platform</span>

            <h1>One platform for <span class="gradient-text">every organisation</span></h1>

            <p>
                Each organisation gets its own isolated database, while a central staff team
                manages and supports all of them from a single place.
            </p>

            <div class="hero-actions">
                <a href="{{ $staffUrl }}" class="btn btn-primary btn-lg">
                    {{ $staffLabel }}
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="#tenants" class="btn btn-ghost btn-lg">See example tenants</a>
            </div>
        </div>
    </header>

    <main>
        <section id="tenants">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Try it</div>
                    <h2>Example tenants</h2>
                    <p>Each tenant has its own portal on its own domain, backed by its own database. Open one to see it.</p>
                </div>

                @if ($tenants->isEmpty())
                    <p class="empty">No tenants have been created yet.</p>
                @else
                    <div class="tenant-links">
                        @foreach ($tenants as $tenant)
                            <a href="{{ $tenant->url() }}" class="card tenant-link">
                                <span class="tenant-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                                <span class="tenant-info">
                                    <h3>{{ $tenant->name }}</h3>
                                    <span class="tenant-domain">{{ $tenant->domain }}</span>
                                </span>
                                <span class="tenant-open">
                                    Open portal
                                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                </span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <section id="how-it-works">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">How it works</div>
                    <h2>Isolated by design</h2>
                    <p>Tenants never share data. A central landlord keeps track of who exists and who may access what.</p>
                </div>

                <div class="cards">
                    <div class="card">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V7l8-4v18"/><path d="M19 21V11l-6-4"/><path d="M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/></svg>
                        </div>
                        <h3>Tenants</h3>
                        <p>Every organisation is a tenant with its own domain and its own database. Users and data stay completely separate.</p>
                    </div>

                    <div class="card">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                        </div>
                        <h3>Staff</h3>
                        <p>Platform staff log in centrally. Admins can access every tenant; managers and support only the tenants they are assigned to.</p>
                    </div>

                    <div class="card">
                        <div class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/></svg>
                        </div>
                        <h3>Landlord</h3>
                        <p>A central database stores tenants, staff and permissions, and routes every request to the right tenant database.</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Architecture</div>
                    <h2>One landlord, many tenants</h2>
                    <p>Each request is matched to a tenant by its domain and switched to that tenant's database.</p>
                </div>

                <div class="diagram">
                    <div class="node node-main">
                        <span class="icon">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/><path d="M3 12c0 1.66 4 3 9 3s9-1.34 9-3"/></svg>
                        </span>
                        <span>Landlord database<small>Tenants · Staff · Roles</small></span>
                    </div>

                    @if ($tenants->isNotEmpty())
                        <div class="connector"></div>

                        <div class="tenants">
                            @foreach ($tenants as $tenant)
                                <a href="{{ $tenant->url() }}" class="node node-link">
                                    <span class="icon">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"/></svg>
                                    </span>
                                    <span>{{ $tenant->name }}<small>{{ $tenant->domain }} · {{ $tenant->database }}</small></span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section id="features">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Features</div>
                    <h2>What's inside</h2>
                    <p>The foundation is in place. More is on the way.</p>
                </div>

                <div class="features">
                    @foreach ([
                        ['Separate database per tenant', true],
                        ['Staff log in, password reset and profile', true],
                        ['Staff roles with tenant access', true],
                        ['Tenant user log in', false],
                        ['Tenant switching for staff', false],
                    ] as [$feature, $available])
                        <div class="feature">
                            <span>{{ $feature }}</span>
                            @if ($available)
                                <span class="status status-available">Available</span>
                            @else
                                <span class="status status-planned">Planned</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section>
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Built with</div>
                    <h2>A modern stack</h2>
                </div>

                <div class="stack">
                    <span>Laravel {{ app()->version() }}</span>
                    <span>PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</span>
                    <span>Spatie Multitenancy</span>
                    <span>Laravel Fortify</span>
                    <span>TiDB Cloud</span>
                    <span>Docker</span>
                    <span>Render</span>
                </div>
            </div>
        </section>

        <section>
            <div class="wrap">
                <div class="cta">
                    <h2>Part of the staff team?</h2>
                    <p>Log in to manage tenants and support their users.</p>
                    <a href="{{ $staffUrl }}" class="btn btn-lg">{{ $staffLabel }}</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
            <span>Laravel {{ app()->version() }}</span>
        </div>
    </footer>
</body>
</html>
