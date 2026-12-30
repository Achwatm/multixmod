@extends('staff.layouts.app')

@section('title', $member->name)

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
@endpush

@section('content')
    <a href="{{ route('admin.staff.index') }}" class="back"><x-icon name="back" class="i" /> Staff</a>

    <div class="page-head">
        <div class="member-head">
            <span class="avatar">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
            <div>
                <h1>{{ $member->name }}
                    <span @class(['badge', 'badge-role-admin' => $member->isAdmin()])>{{ ucfirst($member->role->value) }}</span>
                    <span @class(['badge', $member->is_active ? 'badge-success' : 'badge-muted'])>{{ $member->is_active ? 'Active' : 'Inactive' }}</span>
                </h1>
                <p class="muted">{{ $member->email }}</p>
            </div>
        </div>
        <div class="head-actions">
            @can('toggleStatus', $member)
                <button type="button" class="btn btn-secondary" data-status-toggle data-id="{{ $member->id }}" data-name="{{ $member->name }}" data-active="{{ $member->is_active ? '1' : '0' }}" data-action="{{ route('admin.staff.status', $member) }}">
                    <x-icon :name="$member->is_active ? 'x' : 'check'" class="i" /> {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                </button>
            @endcan
            @can('update', $member)
                <a href="{{ route('admin.staff.edit', $member) }}" class="btn"><x-icon name="edit" class="i" /> Edit</a>
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @unless ($member->is_active)
        <div class="status status-error">This account is inactive and cannot log in.</div>
    @endunless

    <div class="detail-grid">
        <div class="card wide">
            <h2>Details</h2>
            <dl class="facts">
                <dt>Name</dt><dd>{{ $member->name }}</dd>
                <dt>Email</dt><dd>{{ $member->email }}</dd>
                <dt>Role</dt><dd>{{ ucfirst($member->role->value) }}</dd>
                <dt>Status</dt><dd>{{ $member->is_active ? 'Active' : 'Inactive' }}</dd>
                <dt>Joined</dt><dd>{{ $member->created_at?->format('d M Y, H:i') }}</dd>
                <dt>Updated</dt><dd>{{ $member->updated_at?->format('d M Y, H:i') }}</dd>
            </dl>
        </div>

        <div class="card wide">
            <h2>Tenants</h2>
            @if ($member->isAdmin())
                <p class="muted" style="margin: 0">Admins have access to every tenant.</p>
            @elseif ($member->tenants->isEmpty())
                <p class="muted" style="margin: 0">Not assigned to any tenant yet.</p>
            @else
                <ul class="people">
                    @foreach ($member->tenants as $tenant)
                        @php($palette = \App\Models\Theme::palette($tenant->theme, 'light'))
                        <li>
                            <span class="tenant-mark" style="--m-a: {{ $palette['accent'] }}; --m-b: {{ $palette['accent_2'] }};">{{ mb_strtoupper(mb_substr($tenant->name, 0, 1)) }}</span>
                            <div style="flex: 1; min-width: 0">
                                @can('view', $tenant)
                                    <a href="{{ route('admin.tenants.show', $tenant) }}"><strong>{{ $tenant->name }}</strong></a>
                                @else
                                    <strong>{{ $tenant->name }}</strong>
                                @endcan
                                <br><span class="muted">{{ $tenant->domain }}</span>
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>

    @can('toggleStatus', $member)
        @include('partials.manage.status-modal', ['statusModel' => \App\Models\Staff::class, 'statusRoute' => 'admin.staff.status', 'statusBag' => 'toggleStaff'])
    @endcan
@endsection
