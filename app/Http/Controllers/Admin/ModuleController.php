<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModuleRequest;
use App\Models\Module;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ModuleController extends Controller
{
    public function index(): View|RedirectResponse
    {
        Gate::authorize('viewAny', Module::class);

        $modules = Module::query()->withCount('tenants')->orderBy('name')->paginate(10)->withQueryString();

        if ($modules->isEmpty() && $modules->currentPage() > 1) {
            return redirect($modules->url($modules->lastPage()));
        }

        return view('staff.modules.index', ['modules' => $modules]);
    }

    public function show(Request $request, Module $module): View
    {
        Gate::authorize('view', $module);

        return view('staff.modules.show', [
            'module' => $module,
            'tenants' => $request->user('staff')->accessibleTenants()
                ->whereHas('modules', fn ($query) => $query->whereKey($module->id))
                ->with('theme')
                ->orderBy('name')
                ->get(),
            'tenantCount' => $module->tenants()->count(),
        ]);
    }

    public function edit(Module $module): View
    {
        Gate::authorize('update', $module);

        return view('staff.modules.edit', ['module' => $module]);
    }

    public function update(ModuleRequest $request, Module $module): RedirectResponse
    {
        $module->update($request->validated());

        return redirect()->route('admin.modules.show', $module)->with('status', "{$module->name} was updated.");
    }
}
