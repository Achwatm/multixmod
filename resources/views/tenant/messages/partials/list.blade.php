@php($viewer = auth()->user())
<aside class="chat-list" aria-label="Chats">
    <div class="chat-list-head">
        <h1>Messages</h1>
        <a href="{{ route('tenant.messages.create') }}" @class(['btn', 'btn-sm', 'btn-secondary' => request()->routeIs('tenant.messages.create')])><x-icon name="plus" class="i" /> New</a>
    </div>

    @if ($conversations->isEmpty())
        <p class="chat-list-empty">No chats yet. Start one with New.</p>
    @else
        <nav class="chat-items">
            @foreach ($conversations as $chat)
                @php($latest = $chat->latestMessage)
                @php($active = isset($conversation) && $conversation->is($chat))
                <a href="{{ route('tenant.messages.show', $chat) }}" @class(['chat-item', 'active' => $active, 'unread' => $chat->unread_count]) @if ($active) aria-current="page" @endif>
                    @include('tenant.messages.partials.avatar', ['chat' => $chat])
                    <span class="chat-item-body">
                        <span class="chat-item-top">
                            <strong>{{ $chat->title($viewer) }}</strong>
                            @if ($at = $latest?->created_at ?? $chat->created_at)
                                <time datetime="{{ $at->toIso8601String() }}">{{ $at->isToday() ? $at->format('H:i') : ($at->isCurrentYear() ? $at->format('d M') : $at->format('d M Y')) }}</time>
                            @endif
                        </span>
                        <span class="chat-item-bottom">
                            <span class="chat-snippet">
                                @if (! $latest)
                                    No messages yet
                                @elseif ($latest->is_system)
                                    {{ Str::limit($latest->body, 70) }}
                                @elseif ($latest->user_id === $viewer->id)
                                    You: {{ Str::limit($latest->body, 70) }}
                                @elseif ($chat->isGroup())
                                    {{ Str::before($latest->sender?->name ?? 'Former user', ' ') }}: {{ Str::limit($latest->body, 70) }}
                                @else
                                    {{ Str::limit($latest->body, 70) }}
                                @endif
                            </span>
                            @if ($chat->unread_count)
                                <span class="chat-unread" aria-label="{{ $chat->unread_count }} unread">{{ $chat->unread_count > 99 ? '99+' : $chat->unread_count }}</span>
                            @endif
                        </span>
                    </span>
                </a>
            @endforeach
        </nav>
    @endif
</aside>
