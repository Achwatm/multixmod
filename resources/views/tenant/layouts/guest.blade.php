@php($tenant = \App\Models\Tenant::current())
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ $tenant->name }}</title>
    @include('partials.fonts')
    @vite('resources/css/app.css')
    @include('partials.tenant-theme')
</head>
<body>
    <main class="guest">
        <div class="guest-inner">
            <a class="guest-brand" href="{{ route('tenant.home') }}">
                <span class="logo-mark">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                {{ $tenant->name }}
            </a>

            <div class="card">
                @yield('content')
            </div>

            <div class="guest-footer">
                <a href="{{ route('tenant.home') }}">&larr; Back to {{ $tenant->name }}</a>
            </div>
        </div>
    </main>
</body>
</html>
