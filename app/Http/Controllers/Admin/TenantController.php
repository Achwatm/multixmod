<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateTenantRequest;
use App\Models\Tenant;
use App\Support\TenantIcon;
use App\ViewModels\TenantAppearanceOptions;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TenantController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Tenant::class);

        $tenants = $request->user('staff')->accessibleTenants()->with(['theme', 'layout'])->orderBy('name')->paginate(10)->withQueryString();

        if ($tenants->isEmpty() && $tenants->currentPage() > 1) {
            return redirect($tenants->url($tenants->lastPage()));
        }

        return view('staff.tenants.index', ['tenants' => $tenants]);
    }

    public function show(Tenant $tenant): View
    {
        Gate::authorize('view', $tenant);

        return view('staff.tenants.show', [
            'tenant' => $tenant->load(['theme', 'layout', 'authLayout', 'staff']),
        ]);
    }

    public function edit(Tenant $tenant): View
    {
        Gate::authorize('update', $tenant);

        return view('staff.tenants.edit', [
            'tenant' => $tenant,
            'options' => new TenantAppearanceOptions,
        ]);
    }

    public function update(UpdateTenantRequest $request, Tenant $tenant): RedirectResponse
    {
        $tenant->update($request->safe()->except(['icon', 'remove_icon']));

        if ($request->hasFile('icon')) {
            TenantIcon::store($tenant, $request->file('icon'));
        } elseif ($request->boolean('remove_icon')) {
            TenantIcon::remove($tenant);
        }

        return redirect()->route('admin.tenants.show', $tenant)->with('status', 'tenant-updated');
    }
}
