@php($p = \App\Models\Theme::palette($theme, $mode))
<figure class="mock-wrap">
    <figcaption>{{ ucfirst($mode) }} mode</figcaption>
    <div class="mock {{ $layout?->group === \App\Enums\LayoutGroup::Topbar ? 'mock-top-layout' : 'mock-side-layout' }}" data-mock="{{ $mode }}"
         style="--bg: {{ $p['bg'] }}; --surface: {{ $p['surface'] }}; --surface-2: {{ $p['surface_2'] }}; --text: {{ $p['text'] }}; --muted: {{ $p['muted'] }}; --border: {{ $p['border'] }}; --input-border: {{ $p['input_border'] }}; --accent: {{ $p['accent'] }}; --accent-2: {{ $p['accent_2'] }};">
        <div class="mock-nav">
            <span class="mock-brand"><i>T</i> Tenant</span>
            <span class="mock-link active">Dashboard</span>
            <span class="mock-link">Profile</span>
        </div>
        <div class="mock-main">
            <div class="mock-bar">Dashboard <span class="mock-pill">Admin</span></div>
            <div class="mock-body">
                <strong class="mock-h">Welcome back</strong>
                <span class="mock-muted">Here is what is happening today.</span>
                <div class="mock-card">
                    <span class="mock-label">Email</span>
                    <span class="mock-input">anna@example.com</span>
                    <div class="mock-row">
                        <span class="mock-btn">Save</span>
                        <span class="mock-chip">Secondary</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</figure>
