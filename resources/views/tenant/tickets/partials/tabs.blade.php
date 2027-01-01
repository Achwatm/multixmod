@can('viewAny', \App\Models\TicketCategory::class)
<nav class="page-tabs" aria-label="Ticket sections">
    <a href="{{ route('tenant.tickets.index') }}" @class(['active' => $tab === 'tickets']) @if ($tab === 'tickets') aria-current="page" @endif><x-icon name="ticket" class="i" /> Tickets</a>
    <a href="{{ route('tenant.tickets.categories.index') }}" @class(['active' => $tab === 'categories']) @if ($tab === 'categories') aria-current="page" @endif><x-icon name="tag" class="i" /> Categories</a>
</nav>
@endcan
