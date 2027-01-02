@if ($message->user_id)
    @include('tenant.messages.partials.avatar', ['person' => $message->sender, 'size' => $size ?? null])
@else
    <span @class(['chat-avatar', 'inbox-system', $size ?? null]) aria-hidden="true"><x-icon name="bell" class="i" /></span>
@endif
