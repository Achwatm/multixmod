@extends('tenant.layouts.app')

@section('title', 'Inbox')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/tenant/messages.css'])
@endpush

@section('content')
    @include('tenant.messages.partials.tabs')

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="inbox-bar">
        <nav class="status-filter" aria-label="Filter messages">
            <a href="{{ route('tenant.messages.inbox') }}" @class(['active' => ! $unreadOnly])>All <small>{{ $total }}</small></a>
            <a href="{{ route('tenant.messages.inbox', ['filter' => 'unread']) }}" @class(['active' => $unreadOnly])>Unread <small>{{ $unread }}</small></a>
        </nav>
        @if ($unread)
            <form method="POST" action="{{ route('tenant.messages.inbox.read') }}">
                @csrf
                <button type="submit" class="btn btn-sm btn-secondary"><x-icon name="check" class="i" /> Mark all as read</button>
            </form>
        @endif
    </div>

    <div class="card t-list inbox-list">
        @if ($messages->isEmpty())
            <div class="inbox-empty">
                <span class="chat-placeholder-mark"><x-icon name="mail" class="i" /></span>
                <h2>{{ $unreadOnly ? 'All caught up' : 'Your inbox is empty' }}</h2>
                <p class="muted">{{ $unreadOnly ? 'You have read every message.' : 'Messages from the system, like updates about your orders and tickets, show up here.' }}</p>
            </div>
        @else
            <div class="t-row inbox-row t-head">
                <span>Message</span>
                <span>From</span>
                <span>About</span>
                <span>Received</span>
            </div>

            @foreach ($messages as $message)
                <div @class(['t-row', 'inbox-row', 'unread' => ! $message->read_at])>
                    <div class="t-name">
                        @include('tenant.messages.partials.inbox-mark', ['size' => 'chat-avatar-sm'])
                        <div style="min-width: 0">
                            <a href="{{ route('tenant.messages.inbox.show', $message) }}">
                                @unless ($message->read_at)<span class="visually-hidden">Unread: </span>@endunless{{ $message->subject }}
                            </a>
                            <small>{{ Str::limit($message->body, 110) }}</small>
                        </div>
                    </div>
                    <div class="t-cell">{{ $message->senderName() }}</div>
                    <div class="t-cell inbox-about">@include('tenant.messages.partials.related-link', ['class' => 'inbox-chip']){{ $message->relatedLabel() ? '' : '—' }}</div>
                    <div class="t-cell muted" title="{{ $message->created_at->format('d M Y, H:i') }}">{{ $message->created_at->isToday() ? $message->created_at->format('H:i') : $message->created_at->format('d M Y') }}</div>
                </div>
            @endforeach
        @endif
    </div>

    {{ $messages->links('partials.pagination') }}
@endsection
