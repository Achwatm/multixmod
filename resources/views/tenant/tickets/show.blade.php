@extends('tenant.layouts.app')

@section('title', "{$ticket->ticket_number} {$ticket->subject}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/tickets.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.tickets.index') }}" class="back"><x-icon name="back" class="i" /> Tickets</a>

    <div class="page-head">
        <div class="ticket-head">
            <span class="ticket-mark"><x-icon name="ticket" class="i" /></span>
            <div>
                <span class="ticket-number">{{ $ticket->ticket_number }}</span>
                <h1>{{ $ticket->subject }}
                    <span class="badge status-{{ $ticket->status->value }}">{{ $ticket->status->label() }}</span>
                    <span class="badge priority-{{ $ticket->priority->value }}">{{ $ticket->priority->label() }}</span>
                </h1>
            </div>
        </div>
        <div class="head-actions">
            @can('delete', $ticket)
                <button type="button" class="btn btn-secondary" data-delete-open data-id="{{ $ticket->id }}" data-name="{{ $ticket->ticket_number }}" data-action="{{ route('tenant.tickets.destroy', $ticket) }}">
                    <x-icon name="trash" class="i" /> Delete
                </button>
            @endcan
            @can('update', $ticket)
                <a href="{{ route('tenant.tickets.edit', $ticket) }}" class="btn"><x-icon name="edit" class="i" /> Edit</a>
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($ticket->isOverdue())
        <div class="status status-error">This ticket was due {{ $ticket->due_at->diffForHumans() }}.</div>
    @endif

    <div class="detail-grid">
        <div class="card wide">
            <h2>Description</h2>
            <p class="ticket-description">{{ $ticket->description }}</p>
        </div>

        <div class="card">
            <h2>Details</h2>
            <dl class="facts">
                <dt>Requester</dt><dd>{{ $ticket->requester?->name ?? '—' }}</dd>
                <dt>Assigned to</dt><dd>{{ $ticket->assignee?->name ?? 'Unassigned' }}</dd>
                <dt>Category</dt><dd>{{ $ticket->category?->name ?? '—' }}</dd>
                <dt>Priority</dt><dd>{{ $ticket->priority->label() }}</dd>
                <dt>Status</dt><dd>{{ $ticket->status->label() }}</dd>
                <dt>Source</dt><dd>{{ $ticket->source->label() }}</dd>
            </dl>
        </div>

        <div class="card">
            <h2>Timeline</h2>
            <ul class="timeline">
                @foreach ([
                    ['Opened', $ticket->created_at],
                    ['Due', $ticket->due_at],
                    ['First response', $ticket->first_response_at],
                    ['Resolved', $ticket->resolved_at],
                    ['Closed', $ticket->closed_at],
                    ['Last activity', $ticket->last_activity_at],
                ] as [$step, $stepAt])
                    <li @class(['done' => $stepAt && ($step !== 'Due' || $ticket->status->isDone())])>
                        <span>{{ $step }}</span>
                        <strong @class(['overdue' => $step === 'Due' && $ticket->isOverdue()])>{{ $stepAt?->format('d M Y, H:i') ?? '—' }}</strong>
                    </li>
                @endforeach
            </ul>
        </div>

        @if ($ticketFields->isNotEmpty())
            @php($fieldValues = $ticket->ticketFields->pluck('pivot.value', 'id'))
            <div class="card wide">
                <h2>Additional fields</h2>
                <dl class="facts">
                    @foreach ($ticketFields as $ticketField)
                        <dt>{{ $ticketField->display_name }}</dt>
                        <dd @class(['extra-text' => $ticketField->type === \App\Enums\FieldType::Text])>{{ $ticketField->type->display($fieldValues[$ticketField->id] ?? null) }}</dd>
                    @endforeach
                </dl>
            </div>
        @endif
    </div>

    @can('delete', $ticket)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Ticket::class, 'deleteRoute' => 'tenant.tickets.destroy', 'deleteBag' => 'deleteTicket', 'deleteNoun' => 'ticket', 'deleteText' => 'The ticket is removed from every list. It stays in the database as deleted. Confirm with your password.'])
    @endcan
@endsection
