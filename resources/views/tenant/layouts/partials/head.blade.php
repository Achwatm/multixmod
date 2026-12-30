<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
@include('partials.theme-script')
<title>@yield('title') · {{ $tenant->name }}</title>
@include('partials.app-styles')
@include('tenant.layouts.partials.base-styles')
@include('partials.tenant-theme')
