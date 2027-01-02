@extends('tenant.layouts.app')

@section('title', $conversation->title(auth()->user()))

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/tenant/messages.css'])
@endpush

@section('content')
    @php($viewer = auth()->user())
    @php($other = $conversation->isGroup() ? null : $conversation->otherParticipant($viewer))

    @include('tenant.messages.partials.tabs')

    <div class="chat-app is-open">
        @include('tenant.messages.partials.list')

        <section class="chat-main" aria-label="Chat with {{ $conversation->title($viewer) }}">
            <header class="chat-head">
                <a href="{{ route('tenant.messages') }}" class="chat-icon-btn chat-back" aria-label="All chats"><x-icon name="back" class="i" /></a>
                @include('tenant.messages.partials.avatar', ['chat' => $conversation])
                <div class="chat-head-text">
                    <strong>{{ $conversation->title($viewer) }}</strong>
                    <span>
                        @if ($conversation->isGroup())
                            {{ $conversation->participants->count() }} {{ Str::plural('member', $conversation->participants->count()) }}
                        @elseif ($other)
                            {{ ucfirst($other->role->value) }}{{ $other->is_active ? '' : ', inactive' }}
                        @else
                            No longer in this portal
                        @endif
                    </span>
                </div>
                <div class="chat-head-actions">
                    <a href="{{ route('tenant.messages.show', $conversation) }}" class="chat-icon-btn" title="Check for new messages" aria-label="Check for new messages"><x-icon name="reset" class="i" /></a>
                    @if ($conversation->isGroup())
                        @include('tenant.messages.partials.members')
                    @endif
                </div>
            </header>

            <div class="chat-thread" data-chat-thread @if (! $isEarlierPage) data-scroll-end @endif>
                @if ($hasEarlier)
                    <a href="{{ route('tenant.messages.show', [$conversation, 'before' => $messages->first()->id]) }}" class="chat-earlier">Show earlier messages</a>
                @elseif ($isEarlierPage || $messages->isNotEmpty())
                    <p class="chat-start">{{ $conversation->isGroup() ? 'This is the start of the group.' : 'This is the start of your chat.' }}</p>
                @endif

                @if ($isEarlierPage)
                    <a href="{{ route('tenant.messages.show', $conversation) }}" class="chat-earlier">Back to the latest messages</a>
                @endif

                @forelse ($messages as $i => $message)
                    @php($previous = $messages[$i - 1] ?? null)
                    @php($next = $messages[$i + 1] ?? null)
                    @php($sameRun = fn ($a, $b) => $a && $b && ! $a->is_system && ! $b->is_system && $a->user_id === $b->user_id && $a->created_at->isSameDay($b->created_at) && $a->created_at->diffInMinutes($b->created_at, true) < 5)

                    @if (! $previous || ! $previous->created_at->isSameDay($message->created_at))
                        <div class="chat-day"><span>{{ $message->created_at->isToday() ? 'Today' : ($message->created_at->isYesterday() ? 'Yesterday' : $message->created_at->format($message->created_at->isCurrentYear() ? 'l, d F' : 'd F Y')) }}</span></div>
                    @endif

                    @if ($message->is_system)
                        <p class="chat-system">{{ $message->body }} <time datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('H:i') }}</time></p>
                    @else
                        @php($mine = $message->user_id === $viewer->id)
                        @php($first = ! $sameRun($previous, $message))
                        @php($last = ! $sameRun($message, $next))
                        <div @class(['chat-msg', 'mine' => $mine, 'theirs' => ! $mine, 'first' => $first, 'last' => $last]) @if ($loop->last) id="latest" @endif>
                            @if (! $mine)
                                @if ($last)
                                    @include('tenant.messages.partials.avatar', ['person' => $message->sender, 'size' => 'chat-avatar-sm'])
                                @else
                                    <span class="chat-avatar-gap"></span>
                                @endif
                            @endif
                            <div class="chat-stack">
                                @if (! $mine && $first && $conversation->isGroup())
                                    <span class="chat-sender">{{ $message->sender?->name ?? 'Former user' }}</span>
                                @endif
                                <div class="chat-bubble">
                                    @include('tenant.messages.partials.related-link')
                                    <p class="chat-text">{{ $message->body }}</p>
                                </div>
                                @if ($last)
                                    <time class="chat-time" datetime="{{ $message->created_at->toIso8601String() }}">{{ $message->created_at->format('H:i') }}</time>
                                @endif
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="chat-empty">
                        <p>No messages yet. Say hello.</p>
                    </div>
                @endforelse
            </div>

            @can('send', $conversation)
                <form method="POST" action="{{ route('tenant.messages.send', $conversation) }}" class="chat-composer" data-chat-form>
                    @csrf
                    @error('related') <div class="error">{{ $message }}</div> @enderror
                    @error('body') <div class="error">{{ $message }}</div> @enderror
                    <label for="chat-body" class="visually-hidden">Message</label>
                    <textarea id="chat-body" name="body" rows="1" maxlength="5000" required placeholder="Write a message" data-chat-input>{{ old('body') }}</textarea>
                    <div class="chat-composer-bar">
                        @include('tenant.messages.partials.related-picker')
                        <span class="chat-hint">Enter sends, Shift+Enter adds a line</span>
                        <button type="submit" class="btn chat-send"><x-icon name="send" class="i" /> Send</button>
                    </div>
                </form>
            @endcan
        </section>
    </div>

    @include('tenant.messages.partials.related-modal')
@endsection
