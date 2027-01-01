{{-- The tenant's SVG icon when it has one, otherwise the first letter of its name. Goes inside a .logo-mark or .tenant-mark. --}}
@props(['tenant'])
@if ($iconUrl = $tenant->iconUrl())
    <img src="{{ $iconUrl }}" alt="" class="tenant-icon">
@else
    {{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}
@endif
