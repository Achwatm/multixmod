@php($tiles = ($live ?? false ? '<div class="lt-title"></div>' : '').'<div class="lt-tiles"><div class="lt-tile"></div><div class="lt-tile"></div><div class="lt-tile"></div></div><div class="lt-big">'.($live ?? false ? '<span class="lt-cta"></span>' : '').'</div>')
@php($lines = '<div class="lt-line on"></div><div class="lt-line"></div><div class="lt-line"></div><div class="lt-line"></div>')
@php($dots = '<div class="lt-dot on"></div><div class="lt-dot"></div><div class="lt-dot"></div><div class="lt-dot"></div>')
<div @class(['lt', 'tall' => $tall ?? false, 'live' => $live ?? false])>
    @switch($layout?->slug)
        @case('rail')
            <div class="lt-frame"><div class="lt-side" style="width: 28px">{!! $dots !!}</div><div class="lt-main"><div class="lt-bar"></div>{!! $tiles !!}</div></div>
            @break
        @case('floating')
            <div class="lt-frame" style="padding: 5px"><div class="lt-side lt-float" style="width: 30%">{!! $lines !!}</div><div class="lt-main" style="padding: 0"><div class="lt-bar lt-float"></div>{!! $tiles !!}</div></div>
            @break
        @case('brand')
            <div class="lt-frame"><div class="lt-side lt-brand" style="width: 30%">{!! $lines !!}</div><div class="lt-main"><div class="lt-bar"></div>{!! $tiles !!}</div></div>
            @break
        @case('dual')
            <div class="lt-frame"><div class="lt-side" style="width: 24px; background: var(--surface-2)">{!! $dots !!}</div><div class="lt-side" style="width: 26%">{!! $lines !!}</div><div class="lt-main"><div class="lt-bar"></div>{!! $tiles !!}</div></div>
            @break
        @case('topbar')
            <div class="lt-frame col"><div class="lt-hdr"><b></b><i class="on"></i><i></i><i></i><i></i></div><div class="lt-main">{!! $tiles !!}</div></div>
            @break
        @case('tabs')
            <div class="lt-frame col"><div class="lt-hdr"><b></b></div><div class="lt-hdr sub"><i class="on"></i><i></i><i></i><i></i></div><div class="lt-main">{!! $tiles !!}</div></div>
            @break
        @case('mega')
            <div class="lt-frame col"><div class="lt-hdr"><b></b><i class="on"></i><i></i><i></i></div><div class="lt-main">{!! $tiles !!}</div><div class="lt-menu"><span></span><span></span><span></span><span></span></div></div>
            @break
        @case('pill')
            <div class="lt-frame col"><div class="lt-pill"><i class="on"></i><i></i><i></i><i></i></div><div class="lt-main">{!! $tiles !!}</div></div>
            @break
        @default
            <div class="lt-frame"><div class="lt-side" style="width: 30%">{!! $lines !!}</div><div class="lt-main"><div class="lt-bar"></div>{!! $tiles !!}</div></div>
    @endswitch
</div>
