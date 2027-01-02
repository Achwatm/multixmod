@can('viewAny', \App\Models\Conversation::class)
    @php($relatedMessages = \App\Models\Message::query()->visibleTo(auth()->user())->about($related)->with(['sender', 'conversation.participants'])->latest('id')->limit(5)->get())
    <div class="card wide related-messages">
        <div class="related-messages-head">
            <h2>Messages</h2>
            <a href="{{ route('tenant.messages.create', ['related' => $related->getMorphClass().':'.$related->getKey()]) }}" class="btn btn-sm btn-secondary"><x-icon name="message" class="i" /> Send a message about this</a>
        </div>
        @if ($relatedMessages->isEmpty())
            <p class="muted">No messages about this {{ $related->getMorphClass() }} in your chats yet.</p>
        @else
            <ul class="related-message-list">
                @foreach ($relatedMessages as $relatedMessage)
                    <li>
                        <a href="{{ $relatedMessage->isInbox() ? route('tenant.messages.inbox.show', $relatedMessage) : route('tenant.messages.show', $relatedMessage->conversation).'#latest' }}">
                            <span class="related-message-meta"><strong>{{ $relatedMessage->user_id === auth()->id() ? 'You' : $relatedMessage->senderName() }}</strong> {{ $relatedMessage->isInbox() ? 'in your inbox' : 'in '.$relatedMessage->conversation->title(auth()->user()) }}<time datetime="{{ $relatedMessage->created_at->toIso8601String() }}">{{ $relatedMessage->created_at->format('d M, H:i') }}</time></span>
                            <span class="related-message-text">{{ $relatedMessage->subject ? $relatedMessage->subject.': ' : '' }}{{ Str::limit($relatedMessage->body, 160) }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endcan
