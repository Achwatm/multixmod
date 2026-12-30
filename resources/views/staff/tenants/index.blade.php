@extends('staff.layouts.app')

@section('title', 'Tenants')

@push('styles')
    @include('staff.tenants.partials.styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Tenants <span class="badge">{{ $tenants->total() }}</span></h1>
            <p class="muted">{{ auth('staff')->user()->isAdmin() ? 'All tenants on the platform.' : 'Tenants you have been assigned to.' }}</p>
        </div>
    </div>

    <div class="card t-list">
        @if ($tenants->isEmpty())
            <p class="empty">No tenants yet.</p>
        @else
            <div class="t-row t-head">
                <span>Tenant</span>
                <span>Database</span>
                <span>Theme</span>
                <span>Layout</span>
                <span></span>
            </div>

            @foreach ($tenants as $tenant)
                @php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))
                <div class="t-row">
                    <div class="t-name">
                        <span class="tenant-mark" style="--m-a: {{ $palette['accent'] }}; --m-b: {{ $palette['accent_2'] }};">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                        <div style="min-width: 0">
                            <a href="{{ route('admin.tenants.show', $tenant) }}">{{ $tenant->name }}</a>
                            <small>{{ $tenant->domain }}</small>
                        </div>
                    </div>
                    <div class="t-cell"><code class="db">{{ $tenant->database }}</code></div>
                    <div class="t-cell">
                        <span class="swatches">@foreach (['bg', 'accent', 'accent_2'] as $color)<i style="background: {{ $palette[$color] }}"></i>@endforeach</span>
                        {{ $tenant->theme?->name ?? 'Default' }}
                    </div>
                    <div class="t-cell">
                        {{ $tenant->layout?->name ?? 'Default' }}
                        @if ($tenant->layout)
                            <span class="muted">· {{ $tenant->layout->group->label() }}</span>
                        @endif
                    </div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $tenant->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('admin.tenants.show', $tenant) }}"><x-icon name="eye" class="i" /> Show</a>
                            <a href="{{ $tenant->url() }}" target="_blank" rel="noopener"><x-icon name="external" class="i" /> Go to domain</a>
                            @can('update', $tenant)
                                <a href="{{ route('admin.tenants.edit', $tenant) }}"><x-icon name="edit" class="i" /> Update tenant</a>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $tenants->links('partials.pagination') }}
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
