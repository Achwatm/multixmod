{{-- The MultixMod icon on the main domain; on a tenant domain the tenant's icon, or its initial in its own theme colours. --}}
@if (($tenant = \App\Models\Tenant::current()) && $tenant->iconUrl())
    <link rel="icon" type="image/svg+xml" href="{{ $tenant->iconUrl() }}">
@elseif ($tenant)
    @php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))
    @php($svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64"><defs><linearGradient id="g" x1="0" y1="64" x2="64" y2="0" gradientUnits="userSpaceOnUse"><stop offset="0" stop-color="'.$palette['accent'].'"/><stop offset="1" stop-color="'.$palette['accent_2'].'"/></linearGradient></defs><rect width="64" height="64" rx="16" fill="url(#g)"/><text x="32" y="44" text-anchor="middle" font-family="Inter, Arial, sans-serif" font-size="34" font-weight="700" fill="#fff">'.e(mb_strtoupper(mb_substr($tenant->name, 0, 1))).'</text></svg>')
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,{{ rawurlencode($svg) }}">
@else
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/multixmod-icon.svg') }}">
@endif
