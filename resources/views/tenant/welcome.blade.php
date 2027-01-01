<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>{{ $tenant->name }}</title>
    @include('partials.favicon')

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800" rel="stylesheet">

    @vite(['resources/css/landing.css', 'resources/css/portal-preview.css', 'resources/css/showcase.css'])
    @include('partials.tenant-theme')
</head>
<body class="showcase">
    @php($tenant->loadMissing(['theme', 'layout', 'modules']))
    @php($accountUrl = auth('web')->check() ? route('tenant.dashboard') : route('tenant.login'))
    @php($accountLabel = auth('web')->check() ? 'Open dashboard' : 'Sign in')
    @php($moduleIcons = ['Clients' => 'briefcase', 'Products' => 'package', 'Orders' => 'cart', 'Invoices' => 'receipt', 'Messages' => 'message', 'Tasks' => 'checklist', 'Processes' => 'workflow', 'Lists' => 'list'])
    @php($light = \App\Models\Theme::palette($tenant->theme, 'light'))
    @php($dark = \App\Models\Theme::palette($tenant->theme, 'dark'))

    <nav class="nav">
        <div class="wrap">
            <a href="/" class="logo">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                {{ $tenant->name }}
            </a>

            <div class="nav-links">
                <a href="#who">Who it's for</a>
                @if ($tenant->modules->isNotEmpty())
                    <a href="#portal">In the portal</a>
                @endif
                <a href="#look">Look and feel</a>
                <a href="{{ $accountUrl }}" class="btn btn-ghost">{{ $accountLabel }}</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="wrap">
            <span class="pill"><span class="pill-dot"></span> {{ $tenant->name }} portal</span>

            <h1>Welcome to <span class="gradient-text">{{ $tenant->name }}</span></h1>

            <p>
                This is the private portal of {{ $tenant->name }}. Admins, employees and clients sign in here
                to access their account and everything shared with them.
            </p>

            <div class="hero-actions">
                <a href="{{ $accountUrl }}" class="btn btn-primary btn-lg">
                    {{ $accountLabel }}
                    <x-icon name="arrow-right" class="btn-icon" />
                </a>
                <a href="#who" class="btn btn-ghost btn-lg">Who it's for</a>
            </div>

            <div class="portals">
                @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'mode' => 'light', 'class' => 'portal-left'])
                @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'class' => 'portal-center'])
                @include('partials.portal-preview', ['theme' => $tenant->theme, 'name' => $tenant->name, 'url' => $tenant->domain, 'mode' => 'dark', 'class' => 'portal-right'])
            </div>
        </div>
    </header>

    <main>
        <section id="who">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Who it's for</div>
                    <h2>One portal, three kinds of accounts</h2>
                    <p>Your role decides what you see after signing in.</p>
                </div>

                <div class="cards cards-4 roles">
                    @foreach ([
                        ['shield', 'For admins', "Manage every account of {$tenant->name}.", ['Add and edit users', 'Change roles', 'Deactivate access']],
                        ['briefcase', 'For employees', "Work with the clients of {$tenant->name} in one place.", ['Manage client accounts', 'Use the modules switched on', 'Everything in one menu']],
                        ['user', 'For clients', "See your account and everything {$tenant->name} shares with you.", ['Your own dashboard', 'Update your profile', 'Light or dark mode']],
                        ['database', 'Private by design', "{$tenant->name} has its own isolated database.", ['Own database', 'Own domain', 'Never shared with others']],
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

        @if ($tenant->modules->isNotEmpty())
            <section id="portal">
                <div class="wrap">
                    <div class="section-head">
                        <div class="eyebrow">In the portal</div>
                        <h2>What {{ $tenant->name }} works with</h2>
                        <p>These modules are switched on for {{ $tenant->name }}. Admins and employees find them in the menu after signing in.</p>
                    </div>

                    <div class="module-grid module-grid-fit">
                        @foreach ($tenant->modules->sortBy('name') as $module)
                            <div @class(['module-card', 'is-planned' => ! $module->modelExists()])>
                                <span class="icon"><x-icon :name="$moduleIcons[$module->name] ?? 'puzzle'" class="icon-svg" /></span>
                                <span class="module-text">
                                    <strong>{{ $module->name }}</strong>
                                    <small>{{ $module->description }}</small>
                                </span>
                                @unless ($module->modelExists())
                                    <span class="status status-planned">Coming soon</span>
                                @endunless
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>
        @endif

        <section id="look">
            <div class="wrap">
                <div class="section-head">
                    <div class="eyebrow">Look and feel</div>
                    <h2>Made for {{ $tenant->name }}</h2>
                    <p>The portal uses the colours and navigation chosen for {{ $tenant->name }}.</p>
                </div>

                <div class="cards brand-cards">
                    <div class="card">
                        <div class="theme-stack" aria-hidden="true">
                            @foreach (['bg' => 'Background', 'surface' => 'Surface', 'text' => 'Text', 'accent' => 'Accent', 'accent_2' => 'Second accent'] as $color => $label)
                                <span class="theme-row">
                                    <span class="swatches"><i style="--s: {{ $light[$color] }}; --sd: {{ $dark[$color] }}"></i></span>
                                    <span class="theme-name">{{ $label }}</span>
                                </span>
                            @endforeach
                        </div>
                        <h3>{{ $tenant->theme?->name ?? 'Default colours' }}</h3>
                        <p>A colour palette for light and dark mode, picked for {{ $tenant->name }}.</p>
                    </div>

                    <div class="card">
                        <div class="layout-preview" aria-hidden="true">
                            <span class="layout-glyph layout-glyph-large glyph-{{ $tenant->layout?->group->value ?? 'sidebar' }}"><i></i><b></b></span>
                        </div>
                        <h3>{{ $tenant->layout?->name ?? 'Classic sidebar' }}</h3>
                        <p>The navigation of the portal. It works on phones, tablets and large screens.</p>
                    </div>

                    <div class="card">
                        <div class="mode-split" aria-hidden="true">
                            <span class="mode-light"><x-icon name="sun" class="icon-svg" /><i></i><i></i></span>
                            <span class="mode-dark"><x-icon name="moon" class="icon-svg" /><i></i><i></i></span>
                        </div>
                        <h3>Light and dark</h3>
                        <p>Pick light or dark mode after signing in. Your choice is remembered on every device.</p>
                    </div>
                </div>
            </div>
        </section>

        <section>
            <div class="wrap">
                <div class="cta cta-themed">
                    <h2>{{ auth('web')->check() ? 'Welcome back' : 'Ready to start?' }}</h2>
                    <p>{{ auth('web')->check() ? "Continue where you left off in {$tenant->name}." : "Sign in with the account {$tenant->name} gave you." }}</p>
                    <div class="cta-actions">
                        <a href="{{ $accountUrl }}" class="btn btn-lg">{{ $accountLabel }}</a>
                        @guest('web')
                            <a href="{{ route('tenant.password.request') }}" class="btn btn-lg btn-on-color">Forgot your password?</a>
                        @endguest
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="wrap">
            <a href="/" class="logo">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                {{ $tenant->name }}
            </a>
            <nav class="foot-links" aria-label="Footer">
                <a href="#who">Who it's for</a>
                @if ($tenant->modules->isNotEmpty())
                    <a href="#portal">In the portal</a>
                @endif
                <a href="#look">Look and feel</a>
                <a href="{{ $accountUrl }}">{{ $accountLabel }}</a>
            </nav>
            <span class="powered">&copy; {{ date('Y') }} {{ $tenant->name }}, powered by @include('partials.platform-logo', ['size' => 18]) {{ config('app.name') }}</span>
        </div>
    </footer>
</body>
</html>
