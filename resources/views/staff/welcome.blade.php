<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>{{ config('app.name') }}</title>
    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/landing.css', 'resources/css/portal-preview.css', 'resources/css/showcase.css', 'resources/js/landing.js'])
</head>
<body class="showcase">
    @php($staffUrl = auth('staff')->check() ? route('admin.dashboard') : route('login'))
    @php($staffLabel = auth('staff')->check() ? 'Open dashboard' : 'Staff log in')
    @php($adminUrl = parse_url(route('admin.dashboard')))
    @php($features = [
        ['Separate database per tenant', true],
        ['Staff log in, password reset and profile', true],
        ['Staff roles with tenant access', true],
        ['Staff management with activation', true],
        ['Staff assignment to tenants', true],
        ['Tenant management with live preview', true],
        ['Theme library with colour picker', true],
        ['Responsive navigation layouts', true],
        ['Sign-in page layouts per tenant', true],
        ['SVG icons per tenant', true],
        ['Light and dark mode for everyone', true],
        ['Tenant user log in', true],
        ['Tenant user management', true],
        ['Modules switched on per tenant', true],
        ['Public landing page per tenant', true],
        ['Client management', true],
        ['Product catalogue with categories', true],
        ['Support tickets with categories', true],
        ['Orders with a cart and checkout', true],
        ['Direct and group chats with an inbox', true],
        ['Stock kept in step with orders', true],
        ['Custom fields in every module', true],
        ['Creating new tenants', false],
        ['Two-factor authentication', false],
        ['Tenant switching for staff', false],
        ['Real-time chat', false],
    ])

    <nav class="nav">
        <div class="wrap">
            <a href="/" class="logo">
                @include('partials.platform-logo')
                {{ config('app.name') }}
            </a>

            <div class="nav-links">
                <a href="#tenants">Example tenants</a>
                <a href="#how-it-works">How it works</a>
                <a href="#branding">Branding</a>
                <a href="#modules">Modules</a>
                <a href="#features">Features</a>
                @include('partials.theme-switch', ['action' => auth('staff')->check() ? route('admin.theme') : null])
                <a href="{{ $staffUrl }}" class="btn btn-ghost">{{ $staffLabel }}</a>
            </div>
        </div>
    </nav>

    @php($glow = $tenants->take(2)->map(fn ($tenant) => [\App\Models\Theme::palette($tenant->theme, 'light')['accent'], \App\Models\Theme::palette($tenant->theme, 'dark')['accent']]))
    <header class="hero" style="@foreach ($glow as $i => [$light, $dark])--t{{ $i + 1 }}: {{ $light }}; --t{{ $i + 1 }}d: {{ $dark }}; @endforeach">
        <div class="wrap">
            <span class="pill"><span class="pill-dot"></span> Multi-tenant platform</span>

            <h1>One platform for <span class="gradient-text">every organisation</span></h1>

            <p>
                Each organisation gets its own isolated database, its own users and its own look,
                while a central staff team manages and supports all of them from a single place.
            </p>

            <div class="hero-actions">
                <a href="{{ $staffUrl }}" class="btn btn-primary btn-lg">
                    {{ $staffLabel }}
                    <x-icon name="arrow-right" class="btn-icon" />
                </a>
                <a href="#tenants" class="btn btn-ghost btn-lg">See example tenants</a>
            </div>

            <div class="portals">
                @if ($tenants->get(0))
                    @include('partials.portal-preview', ['theme' => $tenants[0]->theme, 'name' => $tenants[0]->name, 'url' => $tenants[0]->domain, 'class' => 'portal-left'])
                @endif
                @include('partials.portal-preview', ['theme' => null, 'name' => config('app.name').' Staff', 'url' => $adminUrl['host'].($adminUrl['path'] ?? ''), 'class' => 'portal-center'])
                @if ($tenants->get(1))
                    @include('partials.portal-preview', ['theme' => $tenants[1]->theme, 'name' => $tenants[1]->name, 'url' => $tenants[1]->domain, 'class' => 'portal-right'])
                @endif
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
                    <div class="tenant-grid">
                        @foreach ($tenants as $tenant)
                            @php($light = \App\Models\Theme::palette($tenant->theme, 'light'))
                            @php($dark = \App\Models\Theme::palette($tenant->theme, 'dark'))
                            <a href="{{ $tenant->url() }}" class="card tenant-card" style="--m-a: {{ $light['accent'] }}; --m-b: {{ $light['accent_2'] }}; --m-da: {{ $dark['accent'] }}; --m-db: {{ $dark['accent_2'] }};">
                                <span class="tenant-band">
                                    <span class="tenant-mark tenant-mark-themed"><x-tenant-initial :tenant="$tenant" /></span>
                                </span>
                                <span class="tenant-body">
                                    <h3>{{ $tenant->name }}</h3>
                                    <span class="tenant-domain"><x-icon name="globe" class="inline-icon" /> {{ $tenant->domain }}</span>
                                    <span class="tenant-theme">
                                        <span class="swatches">
                                            @foreach (['bg', 'surface', 'text', 'accent', 'accent_2'] as $color)
                                                <i style="--s: {{ $light[$color] }}; --sd: {{ $dark[$color] }}"></i>
                                            @endforeach
                                        </span>
                                        {{ $tenant->theme?->name ?? 'Default theme' }}
                                    </span>
                                    <span class="chips">
                                        @forelse ($tenant->modules as $module)
                                            <span class="chip"><x-icon :name="$module->icon()" class="inline-icon" /> {{ $module->name }}</span>
                                        @empty
                                            <span class="chip chip-muted">No modules yet</span>
                                        @endforelse
                                    </span>
                                </span>
                                <span class="tenant-foot">
                                    Open portal
                                    <x-icon name="arrow-right" class="btn-icon" />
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
                    <p>Tenants never share data. A central landlord keeps track of who exists, who may access what and how each portal looks.</p>
                </div>

                <div class="cards cards-4 roles">
                    @foreach ([
                        ['building', 'Tenants', 'Every organisation is a tenant with its own domain and its own database.', ['Own domain', 'Own database', 'Users never mix']],
                        ['users', 'Staff', 'Platform staff log in centrally and support the tenants they look after.', ['Admin, manager or support', 'Access per tenant', 'One login for all']],
                        ['database', 'Landlord', 'A central database that routes every request to the right tenant.', ['Tenants and staff', 'Themes and layouts', 'Modules per tenant']],
                        ['shield', 'Tenant users', 'Each tenant has its own people, with roles that decide what they can do.', ['Admins manage everyone', 'Employees handle clients and orders', 'Clients shop and raise tickets']],
                    ] as [$icon, $title, $text, $facts])
                        <div class="card role">
                            <div class="icon"><x-icon :name="$icon" class="icon-svg" /></div>
                            <h3>{{ $title }}</h3>
                            <p>{{ $text }}</p>
                            <ul class="facts">
                                @foreach ($facts as $fact)
                                    <li><x-icon name="check" class="inline-icon" /> {{ $fact }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endforeach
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
                        <span class="icon"><x-icon name="database" class="icon-svg" /></span>
                        <span>Landlord database<small>Tenants, staff, themes, layouts and modules</small></span>
                    </div>

                    @if ($tenants->isNotEmpty())
                        <div class="connector"></div>

                        <div class="tenants branches">
                            @foreach ($tenants as $tenant)
                                @php($light = \App\Models\Theme::palette($tenant->theme, 'light'))
                                @php($dark = \App\Models\Theme::palette($tenant->theme, 'dark'))
                                <a href="{{ $tenant->url() }}" class="node node-link node-tenant" style="--m-a: {{ $light['accent'] }}; --m-da: {{ $dark['accent'] }};">
                                    <span class="icon"><x-icon name="database" class="icon-svg" /></span>
                                    <span>
                                        {{ $tenant->name }}
                                        <small class="route"><span>{{ $tenant->domain }}</span> <x-icon name="arrow-right" class="inline-icon" /> <code>{{ $tenant->database }}</code></small>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <section id="branding">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Branding</div>
                    <h2>Every portal its own look</h2>
                    <p>Staff choose a theme, a navigation layout, a sign-in page and an icon for each tenant, with a live preview before saving.</p>
                </div>

                <div class="cards brand-cards">
                    <div class="card">
                        <div class="theme-stack" aria-hidden="true">
                            @foreach ($themes as $theme)
                                @php($light = \App\Models\Theme::palette($theme, 'light'))
                                @php($dark = \App\Models\Theme::palette($theme, 'dark'))
                                <span class="theme-row">
                                    <span class="swatches">
                                        @foreach (['surface', 'accent', 'accent_2'] as $color)
                                            <i style="--s: {{ $light[$color] }}; --sd: {{ $dark[$color] }}"></i>
                                        @endforeach
                                    </span>
                                    <span class="theme-name">{{ $theme->name }}</span>
                                </span>
                            @endforeach
                        </div>
                        <h3>{{ $themeCount }} {{ Str::plural('theme', $themeCount) }}</h3>
                        <p>Ready-made and custom colour palettes for light and dark mode, edited with a colour picker and a live preview.</p>
                    </div>

                    <div class="card">
                        <div class="layout-grid" aria-hidden="true">
                            @foreach ($layouts as $layout)
                                <span class="layout-glyph glyph-{{ $layout->group->value }}" title="{{ $layout->name }}"><i></i><b></b></span>
                            @endforeach
                        </div>
                        <h3>{{ $layoutCount }} navigation {{ Str::plural('layout', $layoutCount) }}</h3>
                        <p>Sidebars, rails and top bars. Every layout is responsive and works on phones.</p>
                    </div>

                    <div class="card">
                        <div class="layout-grid" aria-hidden="true">
                            @foreach ($authLayouts as $layout)
                                <span class="layout-glyph auth-glyph glyph-{{ Str::afterLast($layout->view, '.') }}" title="{{ $layout->name }}"><i></i><b></b></span>
                            @endforeach
                        </div>
                        <h3>{{ $authLayouts->count() }} sign-in {{ Str::plural('page', $authLayouts->count()) }}</h3>
                        <p>Split screens, a boxed dialog, a centred form or a banner, all in the tenant's colours.</p>
                    </div>

                    <div class="card">
                        <div class="mode-split" aria-hidden="true">
                            <span class="mode-light"><x-icon name="sun" class="icon-svg" /><i></i><i></i></span>
                            <span class="mode-dark"><x-icon name="moon" class="icon-svg" /><i></i><i></i></span>
                        </div>
                        <h3>Light and dark</h3>
                        <p>Every user picks light or dark mode, remembered across devices. Visitors can switch too, on landing and sign-in pages.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="modules">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Modules</div>
                    <h2>Switch on what a tenant needs</h2>
                    <p>Staff turn modules on or off for each tenant. A module appears in that tenant's menu as soon as it is switched on.</p>
                </div>

                <div class="module-grid">
                    @foreach ($modules as $module)
                        <div @class(['module-card', 'is-planned' => ! $module->modelExists()])>
                            <span class="icon"><x-icon :name="$module->icon()" class="icon-svg" /></span>
                            <span class="module-text">
                                <strong>{{ $module->name }}</strong>
                                <small>{{ $module->description }}</small>
                            </span>
                            @if ($module->modelExists())
                                <span class="status status-available">Available</span>
                            @else
                                <span class="status status-planned">Planned</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="features">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Features</div>
                    <h2>What's inside</h2>
                    <p>The core of the platform is in place. More is on the way.</p>
                </div>

                <div class="feature-groups">
                    <div class="feature-group">
                        <h3><span class="status status-available">Available</span> {{ collect($features)->where(1, true)->count() }} features</h3>
                        <ul class="feature-list">
                            @foreach ($features as [$feature, $available])
                                @if ($available)
                                    <li><span class="feature-icon"><x-icon name="check" class="inline-icon" /></span> {{ $feature }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                    <div class="feature-group feature-group-planned">
                        <h3><span class="status status-planned">Planned</span> Coming next</h3>
                        <ul class="feature-list">
                            @foreach ($features as [$feature, $available])
                                @unless ($available)
                                    <li><span class="feature-icon"><x-icon name="clock" class="inline-icon" /></span> {{ $feature }}</li>
                                @endunless
                            @endforeach
                        </ul>
                    </div>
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
                    <span>Laravel <b>{{ app()->version() }}</b></span>
                    <span>PHP <b>{{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }}</b></span>
                    <span>Spatie Multitenancy</span>
                    <span>Laravel Fortify</span>
                    <span>Vite</span>
                    <span>TiDB Cloud</span>
                    <span>Backblaze B2</span>
                    <span>Docker</span>
                    <span>Render</span>
                </div>
            </div>
        </section>

        <section>
            <div class="wrap">
                <div class="cta">
                    <h2>Part of the staff team?</h2>
                    <p>Log in to manage tenants, staff, themes, layouts and modules.</p>
                    <div class="cta-actions">
                        <a href="{{ $staffUrl }}" class="btn btn-lg">{{ $staffLabel }}</a>
                        @if ($tenants->isNotEmpty())
                            <a href="{{ $tenants->first()->url() }}" class="btn btn-lg btn-on-color">Open {{ $tenants->first()->name }}</a>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <a href="/" class="logo">
                @include('partials.platform-logo')
                {{ config('app.name') }}
            </a>
            <nav class="foot-links" aria-label="Footer">
                <a href="#tenants">Example tenants</a>
                <a href="#how-it-works">How it works</a>
                <a href="#modules">Modules</a>
                <a href="{{ $staffUrl }}">{{ $staffLabel }}</a>
            </nav>
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}, Laravel {{ app()->version() }}</span>
        </div>
    </footer>
</body>
</html>
