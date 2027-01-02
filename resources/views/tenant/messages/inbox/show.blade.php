@extends('tenant.layouts.app')

@section('title', $message->subject)

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/tenant/messages.css'])
@endpush

@section('content')
    @include('tenant.messages.partials.tabs')

    <a href="{{ route('tenant.messages.inbox') }}" class="back"><x-icon name="back" class="i" /> Inbox</a>

    <article class="card inbox-message">
        <header class="inbox-message-head">
            @include('tenant.messages.partials.inbox-mark')
            <div>
                <h1>{{ $message->subject }}</h1>
                <p class="muted">From {{ $message->senderName() }}, <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('d M Y, H:i') }}</time></p>
            </div>
        </header>

        @include('tenant.messages.partials.related-link', ['class' => 'inbox-chip'])

        <p class="inbox-body">{{ $message->body }}</p>

        <footer class="inbox-message-foot">
            <form method="POST" action="{{ route('tenant.messages.inbox.update', $message) }}">
                @csrf
                @method('PATCH')
                <input type="hidden" name="read" value="0">
                <button type="submit" class="btn btn-sm btn-secondary"><x-icon name="mail" class="i" /> Mark as unread</button>
            </form>
            <span class="muted">You can't reply to this message.</span>
        </footer>
    </article>
@endsection
