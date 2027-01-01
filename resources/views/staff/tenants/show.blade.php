@extends('staff.layouts.app')

@section('title', $tenant->name)

@push('styles')
    @vite('resources/css/manage/base.css')
@endpush

@section('content')
    @php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))

    @include('staff.tenants.partials.header', ['tab' => 'overview'])

    <div class="detail-grid">
        <div class="card">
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

        <div class="card">
            <h2>Auth layout</h2>
            @include('staff.tenants.partials.auth-layout-thumb', ['layout' => $tenant->authLayout, 'tall' => true])
            <div class="pick-meta">
                <div>
                    <strong>{{ $tenant->authLayout?->name ?? 'Default' }}</strong>
                    <span class="muted">{{ $tenant->authLayout?->group->label() ?? 'Log-in and password pages' }}</span>
                </div>
                @if ($tenant->authLayout?->preview_path)
                    <a href="{{ asset($tenant->authLayout->preview_path) }}" target="_blank" rel="noopener">Preview</a>
                @endif
            </div>
            @if ($tenant->authLayout?->description)
                <p class="muted" style="margin: 10px 0 0; font-size: 14px">{{ $tenant->authLayout->description }}</p>
            @endif
        </div>

        <div class="card wide">
            <h2 class="card-title">Assigned staff <span class="badge">{{ $tenant->staff->count() }}</span></h2>
            <p class="muted">Managers and support staff with access to this tenant. Admins can access every tenant without being assigned.</p>
            @if ($tenant->staff->isEmpty())
                <p class="muted" style="margin: 0">Nobody is assigned to this tenant.</p>
            @else
                <ul class="people assigned">
                    @foreach ($tenant->staff->sortBy('name') as $member)
                        @php($canView = auth()->user()->can('view', $member))
                        <li>
                            <span class="avatar">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                            <div class="person-info"><strong>{{ $member->name }}</strong><span class="muted">{{ $member->email }}</span></div>
                            <span class="badge">{{ ucfirst($member->role->value) }}</span>
                            @if ($canView || auth()->user()->can('update', $tenant))
                                <details class="dropdown">
                                    <summary aria-label="Actions for {{ $member->name }}"><x-icon name="more" class="i" /></summary>
                                    <div class="dropdown-menu">
                                        @if ($canView)
                                            <a href="{{ route('admin.staff.show', $member) }}"><x-icon name="eye" class="i" /> View profile</a>
                                        @endif
                                        @can('update', $tenant)
                                            <form method="POST" action="{{ route('admin.tenants.staff.destroy', [$tenant, $member]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="danger"><x-icon name="user-minus" class="i" /> Remove from tenant</button>
                                            </form>
                                        @endcan
                                    </div>
                                </details>
                            @else
                                <span></span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
            @can('update', $tenant)
                <div class="assign-footer">
                    <button type="button" class="btn btn-secondary" data-open-assign><x-icon name="user-plus" class="i" /> Assign staff</button>
                </div>
            @endcan
        </div>
    </div>

    @can('update', $tenant)
        @include('staff.tenants.partials.assign-staff-modal')
    @endcan
@endsection
