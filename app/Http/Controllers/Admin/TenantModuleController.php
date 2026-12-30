<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Module;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TenantModuleController extends Controller
{
    public function index(Tenant $tenant): View
    {
        Gate::authorize('view', $tenant);

        return view('staff.tenants.modules', [
            'tenant' => $tenant->load('theme'),
            'modules' => Module::query()->orderBy('name')->get(),
            'active' => $tenant->modules()->get()->keyBy('id'),
        ]);
    }

    public function store(Tenant $tenant, Module $module): RedirectResponse
    {
        Gate::authorize('update', $tenant);

        $tenant->modules()->syncWithoutDetaching([$module->id]);

        return back()->with('status', "{$module->name} was activated for {$tenant->name}.");
    }

    public function destroy(Tenant $tenant, Module $module): RedirectResponse
    {
        Gate::authorize('update', $tenant);

        $tenant->modules()->detach($module->id);

        return back()->with('status', "{$module->name} was deactivated for {$tenant->name}.");
    }
}
