@extends('staff.layouts.app')

@section('title', 'Themes')

@push('styles')
    @include('staff.tenants.partials.styles')
    @include('staff.themes.partials.styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Themes <span class="badge">{{ $themes->total() }}</span></h1>
            <p class="muted">Color palettes tenants can use. Empty colors fall back to the platform defaults.</p>
        </div>
        @can('create', \App\Models\Theme::class)
            <div class="head-actions">
                <a href="{{ route('admin.themes.create') }}" class="btn"><x-icon name="plus" class="i" /> New theme</a>
            </div>
        @endcan
    </div>

    @if (session('status') === 'theme-deleted')
        <div class="status">Theme deleted.</div>
    @endif

    @if ($themes->isEmpty())
        <div class="card"><p class="empty">No themes yet.</p></div>
    @else
        <div class="options">
            @foreach ($themes as $theme)
                <div class="option theme-card">
                    @include('staff.tenants.partials.theme-preview', ['theme' => $theme])
                    <div class="option-body">
                        <strong><a href="{{ route('admin.themes.show', $theme) }}">{{ $theme->name }}</a></strong>
                        <p>{{ trans_choice('{0} Not used yet|{1} Used by 1 tenant|[2,*] Used by :count tenants', $theme->tenants_count) }}</p>
                    </div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $theme->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('admin.themes.show', $theme) }}"><x-icon name="eye" class="i" /> Show theme</a>
                            @can('update', $theme)
                                <a href="{{ route('admin.themes.edit', $theme) }}"><x-icon name="edit" class="i" /> Edit theme</a>
                            @endcan
                            @can('delete', $theme)
                                <button type="button" class="danger" data-delete-theme data-id="{{ $theme->id }}" data-name="{{ $theme->name }}" data-action="{{ route('admin.themes.destroy', $theme) }}"><x-icon name="trash" class="i" /> Delete theme</button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        </div>
    @endif

    {{ $themes->links('partials.pagination') }}

    @include('staff.themes.partials.delete-modal')
@endsection

@push('scripts')
    <script>
        document.addEventListener('click', (event) => {
            document.querySelectorAll('details.dropdown[open]').forEach((dropdown) => {
                if (! dropdown.contains(event.target)) dropdown.open = false;
            });
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') document.querySelectorAll('details.dropdown[open]').forEach((dropdown) => (dropdown.open = false));
        });
    </script>
@endpush
