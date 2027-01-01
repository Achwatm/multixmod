<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
@include('tenant.layouts.auth.partials.head')
<body class="auth-layout-banner">
    <main class="guest auth-split">
        @include('tenant.layouts.auth.partials.panel', ['portals' => false])
        @include('tenant.layouts.auth.partials.form')
    </main>
</body>
</html>
