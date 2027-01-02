@extends('tenant.layouts.app')

@section('title', 'Messages')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/tenant/messages.css'])
@endpush

@section('content')
    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @include('tenant.messages.partials.tabs')

    <div class="chat-app">
        @include('tenant.messages.partials.list')

        <section class="chat-main chat-placeholder">
            <span class="chat-placeholder-mark"><x-icon name="message" class="i" /></span>
            <h2>{{ $conversations->isEmpty() ? 'Start your first chat' : 'Choose a chat' }}</h2>
            <p class="muted">{{ auth()->user()->hasRole(\App\Enums\TenantRole::Client) ? 'Pick a chat on the left, or send the team a new message.' : 'Pick a chat on the left, or start a new one with a colleague, a client or a group.' }}</p>
            <a href="{{ route('tenant.messages.create') }}" class="btn"><x-icon name="plus" class="i" /> New message</a>
        </section>
    </div>
@endsection
