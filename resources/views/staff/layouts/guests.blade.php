<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') · {{ config('app.name') }} Staff</title>
    @include('staff.partials.styles')
    <style>
        .guest { min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 24px 16px; }
        .guest-inner { width: 100%; max-width: 400px; }
        .brand { text-align: center; font-weight: 700; font-size: 18px; margin-bottom: 24px; }
    </style>
</head>
<body>
    <main class="guest">
        <div class="guest-inner">
            <div class="brand">{{ config('app.name') }} · Staff</div>
            <div class="card">
                @yield('content')
            </div>
        </div>
    </main>
</body>
</html>
