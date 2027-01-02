@php($chatUnread = \App\Models\Conversation::unreadCountFor(auth()->user()))
@php($inboxUnread = \App\Models\Message::query()->inbox(auth()->user())->whereNull('read_at')->count())
@php($onInbox = request()->routeIs('tenant.messages.inbox*'))
<nav class="page-tabs messages-tabs" aria-label="Message sections">
    <a href="{{ route('tenant.messages') }}" @class(['active' => ! $onInbox]) @if (! $onInbox) aria-current="page" @endif>
        <x-icon name="message" class="i" /> Chats
        @if ($chatUnread)
            <span class="tab-count" aria-label="{{ $chatUnread }} unread">{{ $chatUnread > 99 ? '99+' : $chatUnread }}</span>
        @endif
    </a>
    <a href="{{ route('tenant.messages.inbox') }}" @class(['active' => $onInbox]) @if ($onInbox) aria-current="page" @endif>
        <x-icon name="mail" class="i" /> Inbox
        @if ($inboxUnread)
            <span class="tab-count" aria-label="{{ $inboxUnread }} unread">{{ $inboxUnread > 99 ? '99+' : $inboxUnread }}</span>
        @endif
    </a>
</nav>
