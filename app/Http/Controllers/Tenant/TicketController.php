<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\TenantRole;
use App\Enums\TicketPriority;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeleteTicketRequest;
use App\Http\Requests\Tenant\TicketRequest;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketField;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Ticket::class);

        $status = TicketStatus::tryFrom((string) $request->query('status'));

        $tickets = Ticket::query()
            ->visibleTo($request->user())
            ->with(['requester', 'assignee', 'category'])
            ->when($status, fn ($query) => $query->where('status', $status))
            ->orderByDesc('last_activity_at')
            ->paginate(10)
            ->withQueryString();

        if ($tickets->isEmpty() && $tickets->currentPage() > 1) {
            return redirect($tickets->url($tickets->lastPage()));
        }

        return view('tenant.tickets.index', [
            'tickets' => $tickets,
            'status' => $status,
            'counts' => Ticket::query()->visibleTo($request->user())->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Ticket::class);

        return view('tenant.tickets.create', [
            'ticket' => new Ticket(['priority' => TicketPriority::Medium, 'status' => TicketStatus::Open, 'source' => TicketSource::Web, 'requester_id' => $request->user()->id]),
            ...$this->formOptions(),
        ]);
    }

    public function store(TicketRequest $request): RedirectResponse
    {
        $ticket = DB::connection('tenant')->transaction(function () use ($request) {
            $ticket = Ticket::create($request->ticketAttributes());
            $ticket->ticketFields()->sync($request->ticketFieldValues());

            return $ticket;
        });

        return redirect()->route('tenant.tickets.show', $ticket)->with('status', "{$ticket->ticket_number} was opened.");
    }

    public function show(Ticket $ticket): View
    {
        Gate::authorize('view', $ticket);

        return view('tenant.tickets.show', [
            'ticket' => $ticket->load(['requester', 'assignee', 'category', 'ticketFields']),
            'ticketFields' => TicketField::query()->orderBy('display_name')->get(),
        ]);
    }

    public function edit(Ticket $ticket): View
    {
        Gate::authorize('update', $ticket);

        return view('tenant.tickets.edit', ['ticket' => $ticket->load('ticketFields'), ...$this->formOptions()]);
    }

    public function update(TicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->fill($request->ticketAttributes());

        // The first change by someone other than the requester counts as the first response.
        if ($ticket->first_response_at === null && $ticket->requester_id !== $request->user()->id) {
            $ticket->first_response_at = now();
        }

        DB::connection('tenant')->transaction(function () use ($request, $ticket) {
            $ticket->save();
            $ticket->ticketFields()->sync($request->ticketFieldValues());
        });

        return redirect()->route('tenant.tickets.show', $ticket)->with('status', "{$ticket->ticket_number} was updated.");
    }

    public function destroy(DeleteTicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $ticket->delete();

        return redirect()->route('tenant.tickets.index')->with('status', "{$ticket->ticket_number} was deleted.");
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => TicketCategory::query()->orderBy('name')->get(),
            'ticketFields' => TicketField::query()->orderBy('display_name')->get(),
            'users' => User::query()->where('is_active', true)->orderBy('name')->get(),
            'agents' => User::query()->where('is_active', true)->whereIn('role', [TenantRole::Admin, TenantRole::Employee])->orderBy('name')->get(),
        ];
    }
}
