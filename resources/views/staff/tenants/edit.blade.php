@extends('staff.layouts.app')

@section('title', "Update {$tenant->name}")

@push('styles')
    @vite('resources/css/manage/base.css')
@endpush

@section('content')
    <a href="{{ route('admin.tenants.show', $tenant) }}" class="back"><x-icon name="back" class="i" /> {{ $tenant->name }}</a>

    <div class="page-head">
        <div>
            <h1>Update tenant</h1>
            <p class="muted">Choose the colors, navigation and sign-in pages of the {{ $tenant->name }} portal. Changes apply on the next page load.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.tenants.update', $tenant) }}" enctype="multipart/form-data" data-tenant-form>
        @csrf
        @method('PUT')

        <div class="edit-grid">
            <div>
                <nav class="edit-jump" aria-label="Sections">
                    <a href="#icon" data-jump="icon"><x-icon name="globe" class="i" /><span>Icon<small>{{ $tenant->icon_path ? 'Custom SVG' : 'First letter' }}</small></span></a>
                    <a href="#theme" data-jump="theme"><x-icon name="palette" class="i" /><span>Theme<small data-current="theme_id">{{ $tenant->theme?->name ?? 'Default' }}</small></span></a>
                    <a href="#layout" data-jump="layout"><x-icon name="layers" class="i" /><span>Layout<small data-current="layout_id">{{ $tenant->layout?->name ?? 'Default' }}</small></span></a>
                    <a href="#auth-layout" data-jump="auth-layout"><x-icon name="key" class="i" /><span>Auth layout<small data-current="auth_layout_id">{{ $tenant->authLayout?->name ?? 'Default' }}</small></span></a>
                </nav>

                <section class="card edit-section" id="icon" aria-labelledby="icon-title">
                    <header class="edit-section-head">
                        <span class="edit-section-icon"><x-icon name="globe" /></span>
                        <div>
                            <h2 id="icon-title">Icon</h2>
                            <p class="muted">Shown in the menu, on the log-in and landing pages and as the browser tab icon. Without one, the first letter of the name is used.</p>
                        </div>
                    </header>
                    <div class="icon-field">
                        <span class="icon-preview" aria-hidden="true">
                            <span class="tenant-mark icon-preview-mark" data-icon-preview>
                                <x-tenant-initial :tenant="$tenant" />
                            </span>
                        </span>
                        <div class="icon-controls">
                            <label class="btn btn-secondary icon-upload">
                                <x-icon name="plus" class="i" /> {{ $tenant->icon_path ? 'Replace icon' : 'Upload icon' }}
                                <input type="file" name="icon" accept=".svg,image/svg+xml" class="visually-hidden" data-icon-input>
                            </label>
                            <p class="muted icon-hint" data-icon-name>SVG only, up to 512 KB. Square images look best. Scripts and links inside the file are removed.</p>
                            @if ($tenant->icon_path)
                                <label class="checkbox icon-remove-toggle">
                                    <input type="hidden" name="remove_icon" value="0">
                                    <input type="checkbox" name="remove_icon" value="1" @checked(old('remove_icon'))> Remove the icon and use the first letter
                                </label>
                            @endif
                            @error('icon') <div class="error">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </section>

                <section class="card edit-section" id="theme" aria-labelledby="theme-title">
                    <header class="edit-section-head">
                        <span class="edit-section-icon"><x-icon name="palette" /></span>
                        <div>
                            <h2 id="theme-title">Theme</h2>
                            <p class="muted">The colors of the whole portal, in light and dark mode.</p>
                        </div>
                        <span class="badge">{{ $options->themes->count() + 1 }} options</span>
                    </header>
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
                </section>

                <section class="card edit-section" id="layout" aria-labelledby="layout-title">
                    <header class="edit-section-head">
                        <span class="edit-section-icon"><x-icon name="layers" /></span>
                        <div>
                            <h2 id="layout-title">Layout</h2>
                            <p class="muted">The navigation of the portal once people are signed in.</p>
                        </div>
                        <span class="badge">{{ $options->layouts->count() }} options</span>
                    </header>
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
                </section>

                <section class="card edit-section" id="auth-layout" aria-labelledby="auth-layout-title">
                    <header class="edit-section-head">
                        <span class="edit-section-icon"><x-icon name="key" /></span>
                        <div>
                            <h2 id="auth-layout-title">Auth layout</h2>
                            <p class="muted">The log-in, password reset and password confirmation pages.</p>
                        </div>
                        <span class="badge">{{ $options->authLayouts->count() }} options</span>
                    </header>
                    @error('auth_layout_id') <div class="error">{{ $message }}</div> @enderror
                    @foreach ($options->authLayoutGroups() as $group => $groupLayouts)
                        <p class="group-title">{{ $group }}</p>
                        <div class="options">
                            @foreach ($groupLayouts as $authLayout)
                                <label class="option">
                                    <input type="radio" name="auth_layout_id" value="{{ $authLayout->id }}" @checked((string) old('auth_layout_id', $tenant->auth_layout_id) === (string) $authLayout->id)>
                                    @include('staff.tenants.partials.auth-layout-thumb', ['layout' => $authLayout])
                                    <span class="option-body">
                                        <strong>{{ $authLayout->name }} <span class="check"><x-icon name="check" class="i" /></span></strong>
                                        <p>{{ $authLayout->description }}</p>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    @endforeach
                </section>

                <div class="edit-actions">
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
                    <div class="live" data-preview data-themes="{{ json_encode($options->previewThemes()) }}" data-layouts="{{ json_encode($options->previewLayouts()) }}">
                        <p class="live-label">Portal</p>
                        @foreach ($options->layouts as $layout)
                            <div data-preview-layout="{{ $layout->id }}" @if ((string) old('layout_id', $tenant->layout_id) !== (string) $layout->id) hidden @endif>
                                @include('staff.tenants.partials.layout-thumb', ['layout' => $layout, 'live' => true])
                            </div>
                        @endforeach
                        <p class="live-label">Sign-in page</p>
                        @foreach ($options->authLayouts as $authLayout)
                            <div data-preview-auth="{{ $authLayout->id }}" @if ((string) old('auth_layout_id', $tenant->auth_layout_id) !== (string) $authLayout->id) hidden @endif>
                                @include('staff.tenants.partials.auth-layout-thumb', ['layout' => $authLayout, 'tall' => true])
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
