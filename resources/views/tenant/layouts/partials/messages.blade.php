@can('viewAny', \App\Models\Conversation::class)
    @php($unreadChats = \App\Models\Conversation::unreadCountFor(auth()->user()))
    @php($unreadMessages = $unreadChats + \App\Models\Message::query()->inbox(auth()->user())->whereNull('read_at')->count())
    <a href="{{ $unreadMessages && ! $unreadChats ? route('tenant.messages.inbox') : route('tenant.messages') }}" @class(['tl-icon-btn', 'tl-count', 'active' => request()->routeIs('tenant.messages*')]) title="Messages" aria-label="Messages, {{ $unreadMessages }} unread">
        <x-icon name="message" class="tl-icon" />
        @if ($unreadMessages)
            <span class="tl-badge">{{ $unreadMessages > 99 ? '99+' : $unreadMessages }}</span>
        @endif
    </a>
@endcan
