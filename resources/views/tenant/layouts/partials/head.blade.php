<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@include('partials.theme-script')
<title>@yield('title') · {{ $tenant->name }}</title>
@include('partials.favicon')
@include('partials.fonts')
@vite(['resources/css/app.css', 'resources/css/nav/base.css', 'resources/js/app.js'])
@include('partials.tenant-theme')
