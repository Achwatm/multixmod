@extends('staff.layouts.app')

@section('title', "Update {$tenant->name}")

@push('styles')
    @include('staff.tenants.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.tenants.show', $tenant) }}" class="back"><x-icon name="back" class="i" /> {{ $tenant->name }}</a>

    <div class="page-head">
        <div>
            <h1>Update tenant</h1>
            <p class="muted">Choose the colors and navigation of the {{ $tenant->name }} portal. Changes apply on the next page load.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.tenants.update', $tenant) }}" data-tenant-form>
        @csrf
        @method('PUT')

        <div class="edit-grid">
            <div>
                <h2 class="section-title" style="margin-top: 0">Theme <span>{{ $options->themes->count() + 1 }} options</span></h2>
                @error('theme_id') <div class="error">{{ $message }}</div> @enderror
                <div class="options">
                    <label class="option">
                        <input type="radio" name="theme_id" value="" @checked(old('theme_id', $tenant->theme_id) === null || old('theme_id') === '')>
                        @include('staff.tenants.partials.theme-preview', ['theme' => null])
                        <span class="option-body">
                            <strong>Default <span class="check"><x-icon name="check" class="i" /></span></strong>
                            <p>Platform default colors</p>
                        </span>
                    </label>
                    @foreach ($options->themes as $theme)
                        <label class="option">
                            <input type="radio" name="theme_id" value="{{ $theme->id }}" @checked((string) old('theme_id', $tenant->theme_id) === (string) $theme->id)>
                            @include('staff.tenants.partials.theme-preview', ['theme' => $theme])
                            <span class="option-body">
                                <strong>{{ $theme->name }} <span class="check"><x-icon name="check" class="i" /></span></strong>
                                <p>{{ trans_choice('{0} Not used yet|{1} Used by 1 tenant|[2,*] Used by :count tenants', $theme->tenants_count) }}</p>
                            </span>
                        </label>
                    @endforeach
                </div>

                <h2 class="section-title">Layout <span>{{ $options->layouts->count() }} options</span></h2>
                @error('layout_id') <div class="error">{{ $message }}</div> @enderror
                @foreach ($options->layoutGroups() as $group => $groupLayouts)
                    <p class="group-title">{{ $group }}</p>
                    <div class="options">
                        @foreach ($groupLayouts as $layout)
                            <label class="option">
                                <input type="radio" name="layout_id" value="{{ $layout->id }}" @checked((string) old('layout_id', $tenant->layout_id) === (string) $layout->id)>
                                @include('staff.tenants.partials.layout-thumb', ['layout' => $layout])
                                <span class="option-body">
                                    <strong>{{ $layout->name }} <span class="check"><x-icon name="check" class="i" /></span></strong>
                                    <p>{{ $layout->description }}</p>
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endforeach

                <div class="form-actions">
                    <button type="submit" class="btn">Save changes</button>
                    <a href="{{ route('admin.tenants.show', $tenant) }}" class="btn btn-secondary">Cancel</a>
                </div>
            </div>

            <aside class="edit-aside">
                <div class="card live-card">
                    <div class="live-head">
                        <h2>Live preview</h2>
                        <div class="live-mode" role="group" aria-label="Preview mode">
                            <button type="button" data-preview-mode="light">Light</button>
                            <button type="button" data-preview-mode="dark">Dark</button>
                        </div>
                    </div>
                    <div class="live" data-preview>
                        @foreach ($options->layouts as $layout)
                            <div data-preview-layout="{{ $layout->id }}" @if ((string) old('layout_id', $tenant->layout_id) !== (string) $layout->id) hidden @endif>
                                @include('staff.tenants.partials.layout-thumb', ['layout' => $layout, 'live' => true])
                            </div>
                        @endforeach
                    </div>
                    <div class="live-meta">
                        <strong data-preview-title></strong>
                        <span class="muted" data-preview-subtitle></span>
                        <p data-preview-description></p>
                    </div>
                </div>
            </aside>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        (() => {
            const themes = @js($options->previewThemes());
            const layouts = @js($options->previewLayouts());
            const form = document.querySelector('[data-tenant-form]');
            const preview = document.querySelector('[data-preview]');
            let mode = document.documentElement.dataset.theme === 'light' ? 'light' : 'dark';

            const render = () => {
                const theme = themes[form.querySelector('input[name="theme_id"]:checked')?.value ?? ''] ?? themes[''];
                const layoutId = form.querySelector('input[name="layout_id"]:checked')?.value;
                const layout = layouts[layoutId];

                Object.entries(theme[mode]).forEach(([name, value]) => preview.style.setProperty(`--${name.replace('_', '-')}`, value));
                preview.style.setProperty('--accent-soft', `color-mix(in srgb, ${theme[mode].accent} 14%, transparent)`);
                preview.querySelectorAll('[data-preview-layout]').forEach((el) => (el.hidden = el.dataset.previewLayout !== layoutId));
                document.querySelectorAll('[data-preview-mode]').forEach((b) => b.setAttribute('aria-pressed', b.dataset.previewMode === mode));

                document.querySelector('[data-preview-title]').textContent = `${theme.name} · ${layout?.name ?? ''}`;
                document.querySelector('[data-preview-subtitle]').textContent = `${layout?.group ?? ''} · ${mode === 'dark' ? 'Dark' : 'Light'} mode`;
                document.querySelector('[data-preview-description]').textContent = layout?.description ?? '';
            };

            form.addEventListener('change', render);
            document.querySelectorAll('[data-preview-mode]').forEach((button) => button.addEventListener('click', () => {
                mode = button.dataset.previewMode;
                render();
            }));
            render();
        })();
    </script>
@endpush
