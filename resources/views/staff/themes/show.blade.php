@extends('staff.layouts.app')

@section('title', $theme->name)

@push('styles')
    @include('staff.tenants.partials.styles')
    @include('staff.themes.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.themes.index') }}" class="back"><x-icon name="back" class="i" /> Themes</a>

    <div class="page-head">
        <div>
            <h1>{{ $theme->name }}</h1>
            <p class="muted">{{ trans_choice('{0} Not used by any tenant|{1} Used by 1 tenant|[2,*] Used by :count tenants', $usageCount) }}</p>
        </div>
        @can('update', $theme)
            <div class="head-actions">
                <a href="{{ route('admin.themes.edit', $theme) }}" class="btn"><x-icon name="edit" class="i" /> Edit theme</a>
                @can('delete', $theme)
                    <button type="button" class="btn btn-danger" data-delete-theme data-id="{{ $theme->id }}" data-name="{{ $theme->name }}" data-action="{{ route('admin.themes.destroy', $theme) }}"><x-icon name="trash" class="i" /> Delete theme</button>
                @else
                    <button type="button" class="btn btn-danger" disabled title="Used by {{ $usageCount }} {{ Str::plural('tenant', $usageCount) }}. Assign another theme first."><x-icon name="trash" class="i" /> Delete theme</button>
                @endcan
            </div>
        @endcan
    </div>

    @if (session('status') === 'theme-updated')
        <div class="status">Theme updated. Tenants using it see the new colors on their next page load.</div>
    @elseif (session('status') === 'theme-created')
        <div class="status">Theme created. Assign it to a tenant under Tenants → Update tenant.</div>
    @endif

    <div class="detail-grid">
        <div class="card wide">
            <h2>Preview</h2>
            <p class="muted">The portal in the default layout{{ $layout ? " ({$layout->name})" : '' }}.</p>
            <div class="mocks side-by-side">
                @include('staff.themes.partials.mock', ['mode' => 'light'])
                @include('staff.themes.partials.mock', ['mode' => 'dark'])
            </div>
        </div>

        <div class="card wide">
            <h2>Colors</h2>
            <div class="palette-table">
                @foreach (['light', 'dark'] as $mode)
                    @php($palette = \App\Models\Theme::palette($theme, $mode))
                    <div>
                        <h3 style="margin: 0 0 12px; font-size: 15px">{{ ucfirst($mode) }}</h3>
                        <ul>
                            @foreach (\App\Models\Theme::LABELS as $color => $label)
                                <li>
                                    <i style="background: {{ $palette[$color] }}"></i>
                                    {{ $label }}
                                    @unless ($theme->{"{$mode}_{$color}"})
                                        <em>default</em>
                                    @endunless
                                    <code>{{ $palette[$color] }}</code>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="card wide">
            <h2>Tenants using this theme</h2>
            @if ($tenants->isEmpty())
                <p class="muted" style="margin: 0">No tenant you can access uses this theme.</p>
            @else
                <ul class="people">
                    @foreach ($tenants as $tenant)
                        <li>
                            <span class="tenant-mark" style="--m-a: {{ \App\Models\Theme::palette($theme, 'light')['accent'] }}; --m-b: {{ \App\Models\Theme::palette($theme, 'light')['accent_2'] }};">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                            <div style="flex: 1; min-width: 0">
                                <a href="{{ route('admin.tenants.show', $tenant) }}"><strong>{{ $tenant->name }}</strong></a><br>
                                <span class="muted">{{ $tenant->domain }} · {{ $tenant->layout?->name ?? 'Default layout' }}</span>
                            </div>
                            <a href="{{ $tenant->url() }}" target="_blank" rel="noopener" class="btn btn-secondary"><x-icon name="external" class="i" /> Go to domain</a>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @can('delete', $theme)
        @include('staff.themes.partials.delete-modal')
    @endcan
@endsection
