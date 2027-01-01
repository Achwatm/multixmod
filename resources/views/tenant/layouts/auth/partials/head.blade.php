<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('partials.theme-script')
    <title>@yield('title') · {{ $tenant->name }}</title>
    @include('partials.favicon')
    @include('partials.fonts')
    @vite(['resources/css/app.css', 'resources/css/portal-preview.css', 'resources/css/auth.css', 'resources/css/tenant/auth-layouts.css', 'resources/js/auth.js'])
    @include('partials.tenant-theme')
</head>
