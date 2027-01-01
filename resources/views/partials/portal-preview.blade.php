{{-- A small drawing of a portal in the given theme's light and dark colours. Expects $theme (nullable), $name and $url; $mode shows one mode only. --}}
@php($light = \App\Models\Theme::palette($theme, ($mode ?? null) === 'dark' ? 'dark' : 'light'))
@php($dark = \App\Models\Theme::palette($theme, ($mode ?? null) === 'light' ? 'light' : 'dark'))
@php($vars = collect(['bg', 'surface', 'surface_2', 'text', 'muted', 'border', 'accent', 'accent_2'])->map(fn ($color) => '--p-'.str_replace('_', '-', $color).': '.$light[$color].'; --pd-'.str_replace('_', '-', $color).': '.$dark[$color])->join('; '))
<div class="portal {{ $class ?? '' }}" style="{{ $vars }}" aria-hidden="true">
    <div class="portal-bar"><i></i><i></i><i></i><span>{{ $url }}</span></div>
    <div class="portal-body">
        <div class="portal-side">
            <b>{{ mb_strtoupper(mb_substr($name, 0, 1)) }}</b>
            <span class="on"></span><span></span><span></span><span></span>
        </div>
        <div class="portal-main">
            <strong>{{ $name }}</strong>
            <div class="portal-tiles"><span></span><span></span><span></span></div>
            <div class="portal-chart">@foreach ([40, 65, 50, 80, 60, 90, 70] as $height)<i style="height: {{ $height }}%"></i>@endforeach</div>
            <div class="portal-rows"><span></span><span></span><span></span></div>
        </div>
    </div>
</div>
