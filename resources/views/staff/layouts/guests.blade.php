<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ config('app.name') }} Staff</title>
    @include('partials.fonts')
    @vite('resources/css/app.css')
</head>
<body>
    <main class="guest">
        <div class="guest-inner">
            <a class="guest-brand" href="{{ route('home') }}">
                <span class="logo-mark">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2 2 7l10 5 10-5-10-5Z"/><path d="m2 17 10 5 10-5"/><path d="m2 12 10 5 10-5"/></svg>
                </span>
                {{ config('app.name') }} · Staff
            </a>

            <div class="card">
                @yield('content')
            </div>

            <div class="guest-footer">
                <a href="{{ route('home') }}">&larr; Back to {{ config('app.name') }}</a>
            </div>
        </div>
    </main>
</body>
</html>
