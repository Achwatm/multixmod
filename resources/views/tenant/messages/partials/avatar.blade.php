@if (isset($chat) && $chat->isGroup())
    <span @class(['chat-avatar', 'chat-avatar-group', $size ?? null]) aria-hidden="true"><x-icon name="users" class="i" /></span>
@else
    @php($person = isset($chat) ? $chat->otherParticipant(auth()->user()) : $person)
    <span @class(['chat-avatar', $size ?? null]) style="--hue: {{ ($person?->id ?? 0) * 47 % 360 }}" aria-hidden="true">{{ mb_strtoupper(mb_substr($person?->name ?? '?', 0, 1)) }}</span>
@endif
