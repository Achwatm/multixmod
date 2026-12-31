@extends('tenant.layouts.app')

@section('title', 'Clients')

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('tenant.clients.partials.styles')
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Clients <span class="badge">{{ $clients->total() }}</span></h1>
            <p class="muted">All clients, active and inactive.</p>
        </div>
        @can('create', \App\Models\Client::class)
            <div class="head-actions">
                <a href="{{ route('tenant.clients.create') }}" class="btn"><x-icon name="plus" class="i" /> New client</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="card t-list">
        @if ($clients->isEmpty())
            <p class="empty">No clients yet.</p>
        @else
            <div class="t-row m-row c-row t-head">
                <span>Client</span>
                <span>Company</span>
                <span>City</span>
                <span>Status</span>
                <span>Added</span>
                <span></span>
            </div>

            @foreach ($clients as $client)
                <div @class(['t-row', 'm-row', 'c-row', 'inactive' => ! $client->is_active])>
                    <div class="t-name">
                        <span class="avatar member-avatar">{{ mb_strtoupper(mb_substr($client->first_name, 0, 1).mb_substr($client->last_name, 0, 1)) }}</span>
                        <div style="min-width: 0">
                            <a href="{{ route('tenant.clients.show', $client) }}">{{ $client->name }}</a>
                            <small>{{ $client->email ?? $client->phone ?? '—' }}</small>
                        </div>
                    </div>
                    <div class="t-cell">{{ $client->company_name ?? '—' }}</div>
                    <div class="t-cell">{{ $client->city ?? '—' }}</div>
                    <div class="t-cell">
                        <span @class(['badge', $client->is_active ? 'badge-success' : 'badge-muted'])>{{ $client->is_active ? 'Active' : 'Inactive' }}</span>
                    </div>
                    <div class="t-cell muted">{{ $client->created_at?->format('d M Y') }}</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $client->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('tenant.clients.show', $client) }}"><x-icon name="eye" class="i" /> Show</a>
                            @can('update', $client)
                                <a href="{{ route('tenant.clients.edit', $client) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('toggleStatus', $client)
                                <button type="button" @class(['danger' => $client->is_active]) data-status-toggle data-id="{{ $client->id }}" data-name="{{ $client->name }}" data-active="{{ $client->is_active ? '1' : '0' }}" data-action="{{ route('tenant.clients.status', $client) }}">
                                    <x-icon :name="$client->is_active ? 'x' : 'check'" class="i" /> {{ $client->is_active ? 'Deactivate' : 'Activate' }}
                                </button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $clients->links('partials.pagination') }}

    @include('partials.manage.status-modal', ['statusModel' => \App\Models\Client::class, 'statusRoute' => 'tenant.clients.status', 'statusBag' => 'toggleClient', 'statusTexts' => ['deactivate' => 'The client will be marked as inactive. You can activate them again at any time.', 'activate' => 'The client will be marked as active again.']])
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
