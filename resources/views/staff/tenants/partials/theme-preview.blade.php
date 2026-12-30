<div @class(['tp', 'tall' => $tall ?? false])>
    @foreach (['light', 'dark'] as $mode)
        @php($p = \App\Models\Theme::palette($theme, $mode))
        <div class="tp-half" style="--p-bg: {{ $p['bg'] }}; --p-surface: {{ $p['surface'] }}; --p-border: {{ $p['border'] }}; --p-text: {{ $p['text'] }}; --p-muted: {{ $p['muted'] }}; --p-accent: {{ $p['accent'] }}; --p-accent-2: {{ $p['accent_2'] }};">
            <div class="tp-bar"></div>
            <div class="tp-card">
                <div class="tp-line"></div>
                <div class="tp-line short"></div>
                <div class="tp-btn"></div>
            </div>
        </div>
    @endforeach
</div>
