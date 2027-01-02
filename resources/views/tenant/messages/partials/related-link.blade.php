@if ($relatedLabel = $message->relatedLabel())
    @php($relatedIcon = $message->related instanceof \App\Models\Order ? 'clipboard' : 'ticket')
    @can('view', $message->related)
        <a href="{{ route($message->related instanceof \App\Models\Order ? 'tenant.orders.show' : 'tenant.tickets.show', $message->related) }}" @class(['chat-related', $class ?? null])><x-icon :name="$relatedIcon" class="i" /> <span>{{ Str::limit($relatedLabel, 48) }}</span></a>
    @else
        <span @class(['chat-related', $class ?? null])><x-icon :name="$relatedIcon" class="i" /> <span>{{ Str::limit($relatedLabel, 48) }}</span></span>
    @endcan
@endif
