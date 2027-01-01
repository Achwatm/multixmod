@extends('tenant.layouts.app')

@section('title', 'Tickets')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/tickets.css'])
@endpush

@section('content')
    @php($isAgent = auth()->user()->hasRole(\App\Enums\TenantRole::Admin, \App\Enums\TenantRole::Employee))

    <div class="page-head">
        <div>
            <h1>Tickets <span class="badge">{{ $counts->sum() }}</span></h1>
            <p class="muted">{{ $isAgent ? 'Support requests from everyone in the portal.' : 'Your support requests and their status.' }}</p>
        </div>
        @can('create', \App\Models\Ticket::class)
            <div class="head-actions">
                <a href="{{ route('tenant.tickets.create') }}" class="btn"><x-icon name="plus" class="i" /> New ticket</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @include('tenant.tickets.partials.tabs', ['tab' => 'tickets'])

    <nav class="status-filter" aria-label="Filter by status">
        <a href="{{ route('tenant.tickets.index') }}" @class(['active' => ! $status])>All <small>{{ $counts->sum() }}</small></a>
        @foreach (\App\Enums\TicketStatus::cases() as $case)
            <a href="{{ route('tenant.tickets.index', ['status' => $case->value]) }}" @class(['active' => $status === $case])>{{ $case->label() }} <small>{{ $counts[$case->value] ?? 0 }}</small></a>
        @endforeach
    </nav>

    <div class="card t-list">
        @if ($tickets->isEmpty())
            <p class="empty">{{ $status ? 'No tickets with this status.' : 'No tickets yet.' }}</p>
        @else
            <div class="t-row tk-row t-head">
                <span>Ticket</span>
                <span>Requester</span>
                <span>Assigned to</span>
                <span>Priority</span>
                <span>Status</span>
                <span>Due</span>
                <span></span>
            </div>

            @foreach ($tickets as $ticket)
                <div class="t-row tk-row">
                    <div class="t-name">
                        <span class="ticket-mark"><x-icon name="ticket" class="i" /></span>
                        <div style="min-width: 0">
                            <a href="{{ route('tenant.tickets.show', $ticket) }}">{{ $ticket->subject }}</a>
                            <small>{{ $ticket->ticket_number }}{{ $ticket->category ? ", {$ticket->category->name}" : '' }}</small>
                        </div>
                    </div>
                    <div class="t-cell">{{ $ticket->requester?->name ?? '—' }}</div>
                    <div class="t-cell">{{ $ticket->assignee?->name ?? 'Unassigned' }}</div>
                    <div class="t-cell keep"><span class="badge priority-{{ $ticket->priority->value }}">{{ $ticket->priority->label() }}</span></div>
                    <div class="t-cell keep"><span class="badge status-{{ $ticket->status->value }}">{{ $ticket->status->label() }}</span></div>
                    <div @class(['t-cell', 'overdue' => $ticket->isOverdue()]) title="{{ $ticket->due_at?->format('d M Y, H:i') }}">{{ $ticket->status->isDone() ? '—' : ($ticket->due_at?->diffForHumans(short: true) ?? '—') }}</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $ticket->ticket_number }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('tenant.tickets.show', $ticket) }}"><x-icon name="eye" class="i" /> Show</a>
                            @can('update', $ticket)
                                <a href="{{ route('tenant.tickets.edit', $ticket) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('delete', $ticket)
                                <button type="button" class="danger" data-delete-open data-id="{{ $ticket->id }}" data-name="{{ $ticket->ticket_number }}" data-action="{{ route('tenant.tickets.destroy', $ticket) }}">
                                    <x-icon name="trash" class="i" /> Delete
                                </button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $tickets->links('partials.pagination') }}

    @if ($isAgent)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Ticket::class, 'deleteRoute' => 'tenant.tickets.destroy', 'deleteBag' => 'deleteTicket', 'deleteNoun' => 'ticket', 'deleteText' => 'The ticket is removed from every list. It stays in the database as deleted. Confirm with your password.'])
    @endif
@endsection
