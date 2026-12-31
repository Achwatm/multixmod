<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ClientFieldType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ClientFieldRequest;
use App\Http\Requests\Admin\DeleteClientFieldRequest;
use App\Models\Client;
use App\Models\ClientField;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Client fields live in each tenant's database, so every query runs with the tenant made current.
 */
class TenantClientFieldController extends Controller
{
    public function index(Tenant $tenant): View
    {
        Gate::authorize('view', $tenant);

        return view('staff.tenants.client-fields.index', [
            'tenant' => $tenant->load('theme'),
            'fields' => $tenant->execute(fn () => ClientField::query()->withCount('clients')->orderBy('display_name')->get()),
            'moduleActive' => $tenant->hasModule(Client::class),
        ]);
    }

    public function create(Tenant $tenant): View
    {
        Gate::authorize('update', $tenant);

        return view('staff.tenants.client-fields.create', [
            'tenant' => $tenant->load('theme'),
            'field' => new ClientField,
            'types' => ClientFieldType::cases(),
        ]);
    }

    public function store(ClientFieldRequest $request, Tenant $tenant): RedirectResponse
    {
        $field = $tenant->execute(fn () => ClientField::create($request->validated()));

        return redirect()->route('admin.tenants.client-fields.index', $tenant)->with('status', "{$field->display_name} was added.");
    }

    public function edit(Tenant $tenant, int $field): View
    {
        Gate::authorize('update', $tenant);

        return view('staff.tenants.client-fields.edit', [
            'tenant' => $tenant->load('theme'),
            'field' => $tenant->execute(fn () => ClientField::query()->withCount('clients')->findOrFail($field)),
        ]);
    }

    public function update(ClientFieldRequest $request, Tenant $tenant, int $field): RedirectResponse
    {
        $field = $tenant->execute(fn () => tap(ClientField::findOrFail($field))->update($request->validated()));

        return redirect()->route('admin.tenants.client-fields.index', $tenant)->with('status', "{$field->display_name} was updated.");
    }

    public function destroy(DeleteClientFieldRequest $request, Tenant $tenant, int $field): RedirectResponse
    {
        $field = $tenant->execute(fn () => tap(ClientField::findOrFail($field))->delete());

        return redirect()->route('admin.tenants.client-fields.index', $tenant)->with('status', "{$field->display_name} was deleted.");
    }
}
