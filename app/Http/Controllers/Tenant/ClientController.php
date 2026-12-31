<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\ClientRequest;
use App\Http\Requests\Tenant\ToggleClientStatusRequest;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View|RedirectResponse
    {
        Gate::authorize('viewAny', Client::class);

        $clients = Client::query()
            ->orderByDesc('is_active')
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        if ($clients->isEmpty() && $clients->currentPage() > 1) {
            return redirect($clients->url($clients->lastPage()));
        }

        return view('tenant.clients.index', ['clients' => $clients]);
    }

    public function create(): View
    {
        Gate::authorize('create', Client::class);

        return view('tenant.clients.create', ['client' => new Client]);
    }

    public function store(ClientRequest $request): RedirectResponse
    {
        $client = Client::create($request->validated());

        return redirect()->route('tenant.clients.show', $client)->with('status', "{$client->name} was added.");
    }

    public function show(Client $client): View
    {
        Gate::authorize('view', $client);

        return view('tenant.clients.show', ['client' => $client]);
    }

    public function edit(Client $client): View
    {
        Gate::authorize('update', $client);

        return view('tenant.clients.edit', ['client' => $client]);
    }

    public function update(ClientRequest $request, Client $client): RedirectResponse
    {
        $client->update($request->validated());

        return redirect()->route('tenant.clients.show', $client)->with('status', "{$client->name} was updated.");
    }

    public function toggleStatus(ToggleClientStatusRequest $request, Client $client): RedirectResponse
    {
        $client->forceFill(['is_active' => ! $client->is_active])->save();

        return back()->with('status', $client->name.($client->is_active ? ' was activated.' : ' was deactivated.'));
    }
}
