<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="{{ $themeMode }}">
@include('tenant.layouts.auth.partials.head')
<body class="auth-layout-split-reverse">
    <main class="guest auth-split">
        @include('tenant.layouts.auth.partials.panel')
        @include('tenant.layouts.auth.partials.form')
    </main>
</body>
</html>
