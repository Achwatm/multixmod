@php($card = '<div class="at-form"><div class="at-card"><i></i><i></i><b></b></div></div>')
<div @class(['at', 'tall' => $tall ?? false])>
    @switch($layout?->slug)
        @case('split-reverse')
            <div class="at-frame"><div class="at-panel"></div>{!! $card !!}</div>
            @break
        @case('boxed')
            <div class="at-frame at-boxed"><div class="at-box">{!! $card !!}<div class="at-panel"></div></div></div>
            @break
        @case('centered')
            <div class="at-frame">{!! $card !!}</div>
            @break
        @case('banner')
            <div class="at-frame col"><div class="at-panel at-banner"></div>{!! $card !!}</div>
            @break
        @default
            <div class="at-frame">{!! $card !!}<div class="at-panel"></div></div>
    @endswitch
</div>
