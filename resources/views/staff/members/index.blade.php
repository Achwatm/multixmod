@extends('staff.layouts.app')

@section('title', 'Staff')

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
@endpush

@section('content')
    @php($viewer = auth('staff')->user())

    <div class="page-head">
        <div>
            <h1>Staff <span class="badge">{{ $members->total() }}</span></h1>
            <p class="muted">
                @switch($viewer->role)
                    @case(\App\Enums\StaffRole::Admin) All staff members, active and inactive. @break
                    @case(\App\Enums\StaffRole::Manager) Managers and support staff. Inactive support staff are shown too. @break
                    @default Active support staff.
                @endswitch
            </p>
        </div>
        @can('create', \App\Models\Staff::class)
            <div class="head-actions">
                <a href="{{ route('admin.staff.create') }}" class="btn"><x-icon name="user-plus" class="i" /> New staff member</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="card t-list">
        @if ($members->isEmpty())
            <p class="empty">No staff members to show.</p>
        @else
            <div class="t-row m-row t-head">
                <span>Staff member</span>
                <span>Role</span>
                <span>Status</span>
                <span>Tenants</span>
                <span>Joined</span>
                <span></span>
            </div>

            @foreach ($members as $member)
                <div @class(['t-row', 'm-row', 'inactive' => ! $member->is_active])>
                    <div class="t-name">
                        <span class="avatar member-avatar">{{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}</span>
                        <div style="min-width: 0">
                            <a href="{{ route('admin.staff.show', $member) }}">{{ $member->name }}</a>
                            @if ($member->is($viewer)) <span class="muted">(you)</span> @endif
                            <small>{{ $member->email }}</small>
                        </div>
                    </div>
                    <div class="t-cell"><span @class(['badge', 'badge-role-admin' => $member->isAdmin()])>{{ ucfirst($member->role->value) }}</span></div>
                    <div class="t-cell">
                        <span @class(['badge', $member->is_active ? 'badge-success' : 'badge-muted'])>{{ $member->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                    <div class="t-cell">{{ $member->isAdmin() ? 'All' : $member->tenants_count }}</div>
                    <div class="t-cell muted">{{ $member->created_at?->format('d M Y') }}</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $member->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('admin.staff.show', $member) }}"><x-icon name="eye" class="i" /> Show</a>
                            @can('update', $member)
                                <a href="{{ route('admin.staff.edit', $member) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('toggleStatus', $member)
                                <button type="button" @class(['danger' => $member->is_active]) data-status-toggle data-id="{{ $member->id }}" data-name="{{ $member->name }}" data-active="{{ $member->is_active ? '1' : '0' }}" data-action="{{ route('admin.staff.status', $member) }}">
                                    <x-icon :name="$member->is_active ? 'x' : 'check'" class="i" /> {{ $member->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $members->links('partials.pagination') }}

    @can('create', \App\Models\Staff::class)
        @include('partials.manage.status-modal', ['statusModel' => \App\Models\Staff::class, 'statusRoute' => 'admin.staff.status', 'statusBag' => 'toggleStaff'])
    @endcan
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
