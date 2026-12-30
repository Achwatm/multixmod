@extends('staff.layouts.app')

@section('title', $tenant->name)

@push('styles')
    @include('staff.tenants.partials.styles')
@endpush

@section('content')
    @php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))

    <a href="{{ route('admin.tenants.index') }}" class="back"><x-icon name="back" class="i" /> Tenants</a>

    <div class="page-head">
        <div style="display: flex; align-items: center; gap: 14px">
            <span class="tenant-mark" style="width: 52px; height: 52px; font-size: 20px; --m-a: {{ $palette['accent'] }}; --m-b: {{ $palette['accent_2'] }};">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
            <div>
                <h1>{{ $tenant->name }}</h1>
                <p class="muted">{{ $tenant->domain }}</p>
            </div>
        </div>
        <div class="head-actions">
            <a href="{{ $tenant->url() }}" target="_blank" rel="noopener" class="btn btn-secondary"><x-icon name="external" class="i" /> Go to domain</a>
            @can('update', $tenant)
                <a href="{{ route('admin.tenants.edit', $tenant) }}" class="btn"><x-icon name="edit" class="i" /> Update tenant</a>
            @endcan
        </div>
    </div>

    @if (session('status') === 'tenant-updated')
        <div class="status">Tenant updated. The portal now uses the new theme and layout.</div>
    @elseif (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="detail-grid">
        <div class="card wide">
            <h2>Details</h2>
            <dl class="facts">
                <dt>ID</dt><dd>{{ $tenant->id }}</dd>
                <dt>Domain</dt><dd><a href="{{ $tenant->url() }}" target="_blank" rel="noopener">{{ $tenant->domain }}</a></dd>
                <dt>Database</dt><dd><code class="db">{{ $tenant->database }}</code></dd>
                <dt>Created</dt><dd>{{ $tenant->created_at?->format('d M Y, H:i') }}</dd>
                <dt>Updated</dt><dd>{{ $tenant->updated_at?->format('d M Y, H:i') }}</dd>
            </dl>
        </div>

        <div class="card">
            <h2>Theme</h2>
            @include('staff.tenants.partials.theme-preview', ['theme' => $tenant->theme, 'tall' => true])
            <div class="pick-meta">
                <div>
                    <strong>{{ $tenant->theme?->name ?? 'Default' }}</strong>
                    <span class="muted">{{ $tenant->theme ? 'Light and dark palette' : 'Platform default colors' }}</span>
                </div>
                <span class="swatches">@foreach (['bg', 'surface', 'text', 'accent', 'accent_2'] as $color)<i style="background: {{ $palette[$color] }}"></i>@endforeach</span>
            </div>
        </div>

        <div class="card">
            <h2>Layout</h2>
            @include('staff.tenants.partials.layout-thumb', ['layout' => $tenant->layout, 'tall' => true])
            <div class="pick-meta">
                <div>
                    <strong>{{ $tenant->layout?->name ?? 'Default' }}</strong>
                    <span class="muted">{{ $tenant->layout?->group->label() }}</span>
                </div>
                @if ($tenant->layout?->preview_path)
                    <a href="{{ asset($tenant->layout->preview_path) }}" target="_blank" rel="noopener">Preview</a>
                @endif
            </div>
            @if ($tenant->layout?->description)
                <p class="muted" style="margin: 10px 0 0; font-size: 14px">{{ $tenant->layout->description }}</p>
            @endif
        </div>

        <div class="card wide">
            <div class="card-head-row">
                <div>
                    <h2>Assigned staff <span class="badge">{{ $tenant->staff->count() }}</span></h2>
                    <p class="muted">Managers and support staff with access to this tenant. Admins can access every tenant without being assigned.</p>
                </div>
                @can('update', $tenant)
                    <button type="button" class="btn" data-open-assign><x-icon name="user-plus" class="i" /> Assign staff</button>
                @endcan
            </div>
            @if ($tenant->staff->isEmpty())
                <p class="muted" style="margin: 0">Nobody is assigned to this tenant.</p>
            @else
                <ul class="people">
                    @foreach ($tenant->staff->sortBy('name') as $member)
                        <li>
                            <span class="avatar">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                            <div style="flex: 1; min-width: 0"><strong>{{ $member->name }}</strong><br><span class="muted">{{ $member->email }}</span></div>
                            <span class="badge">{{ ucfirst($member->role->value) }}</span>
                            @can('update', $tenant)
                                <form method="POST" action="{{ route('admin.tenants.staff.destroy', [$tenant, $member]) }}" class="tl-inline-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-link remove-btn" aria-label="Remove {{ $member->name }}">Remove</button>
                                </form>
                            @endcan
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @can('update', $tenant)
        @include('staff.tenants.partials.assign-staff-modal')
    @endcan
@endsection
