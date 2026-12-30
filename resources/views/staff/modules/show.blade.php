@extends('staff.layouts.app')

@section('title', $module->name)

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.modules.index') }}" class="back"><x-icon name="back" class="i" /> Modules</a>

    <div class="page-head">
        <div class="member-head module-head">
            <span class="module-mark"><x-icon name="puzzle" class="i" /></span>
            <div>
                <h1>{{ $module->name }}</h1>
                <p class="muted">{{ $module->description ?: 'No description.' }}</p>
            </div>
        </div>
        @can('update', $module)
            <div class="head-actions">
                <a href="{{ route('admin.modules.edit', $module) }}" class="btn"><x-icon name="edit" class="i" /> Edit</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="detail-grid">
        <div class="card wide">
            <h2>Details</h2>
            <dl class="facts">
                <dt>Name</dt><dd>{{ $module->name }}</dd>
                <dt>Description</dt><dd>{{ $module->description ?: '—' }}</dd>
                <dt>Model</dt>
                <dd>
                    <code class="db">{{ $module->model }}</code>
                    @if ($module->modelExists())
                        <span class="badge badge-success">Available</span>
                    @else
                        <span class="badge badge-muted">Not built yet</span>
                    @endif
                </dd>
                <dt>Active for</dt><dd>{{ $tenantCount }} {{ Str::plural('tenant', $tenantCount) }}</dd>
                <dt>Created</dt><dd>{{ $module->created_at?->format('d M Y, H:i') }}</dd>
                <dt>Updated</dt><dd>{{ $module->updated_at?->format('d M Y, H:i') }}</dd>
            </dl>
        </div>

        <div class="card wide">
            <h2>Tenants using this module <span class="badge">{{ $tenants->count() }}</span></h2>
            @if ($tenants->isEmpty())
                <p class="muted" style="margin: 0">{{ $tenantCount ? 'None of the tenants you can access use this module.' : 'No tenant uses this module yet.' }}</p>
            @else
                <ul class="people">
                    @foreach ($tenants as $tenant)
                        @php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))
                        <li>
                            <span class="tenant-mark" style="--m-a: {{ $palette['accent'] }}; --m-b: {{ $palette['accent_2'] }};">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                            <div style="flex: 1; min-width: 0">
                                <a href="{{ route('admin.tenants.modules.index', $tenant) }}"><strong>{{ $tenant->name }}</strong></a>
                                <br><span class="muted">{{ $tenant->domain }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
@endsection
