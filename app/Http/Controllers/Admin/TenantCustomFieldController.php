<?php

namespace App\Http\Controllers\Admin;

use App\Enums\CustomFieldSet;
use App\Enums\FieldType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CustomFieldRequest;
use App\Http\Requests\Admin\DeleteCustomFieldRequest;
use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/**
 * Client fields and product attributes live in each tenant's database, so every query runs with the tenant made current.
 */
class TenantCustomFieldController extends Controller
{
    public function index(Tenant $tenant, CustomFieldSet $fieldSet): View
    {
        Gate::authorize('view', $tenant);

        return view('staff.tenants.custom-fields.index', [
            'tenant' => $tenant->load('theme'),
            'set' => $fieldSet,
            'fields' => $tenant->execute(fn () => $fieldSet->model()::query()->withCount("{$fieldSet->relation()} as values_count")->orderBy('display_name')->get()),
            'moduleActive' => $tenant->hasModule($fieldSet->ownerModel()),
        ]);
    }

    public function create(Tenant $tenant, CustomFieldSet $fieldSet): View
    {
        Gate::authorize('update', $tenant);

        return view('staff.tenants.custom-fields.create', [
            'tenant' => $tenant->load('theme'),
            'set' => $fieldSet,
            'field' => new ($fieldSet->model()),
            'types' => FieldType::cases(),
        ]);
    }

    public function store(CustomFieldRequest $request, Tenant $tenant, CustomFieldSet $fieldSet): RedirectResponse
    {
        $field = $tenant->execute(fn () => $fieldSet->model()::create($request->validated()));

        return redirect()->route('admin.tenants.fields.index', [$tenant, $fieldSet])->with('status', "{$field->display_name} was added.");
    }

    public function edit(Tenant $tenant, CustomFieldSet $fieldSet, int $field): View
    {
        Gate::authorize('update', $tenant);

        return view('staff.tenants.custom-fields.edit', [
            'tenant' => $tenant->load('theme'),
            'set' => $fieldSet,
            'field' => $tenant->execute(fn () => $fieldSet->model()::query()->findOrFail($field)),
        ]);
    }

    public function update(CustomFieldRequest $request, Tenant $tenant, CustomFieldSet $fieldSet, int $field): RedirectResponse
    {
        $field = $tenant->execute(fn () => tap($fieldSet->model()::findOrFail($field))->update($request->validated()));

        return redirect()->route('admin.tenants.fields.index', [$tenant, $fieldSet])->with('status', "{$field->display_name} was updated.");
    }

    public function destroy(DeleteCustomFieldRequest $request, Tenant $tenant, CustomFieldSet $fieldSet, int $field): RedirectResponse
    {
        $field = $tenant->execute(fn () => tap($fieldSet->model()::findOrFail($field))->delete());

        return redirect()->route('admin.tenants.fields.index', [$tenant, $fieldSet])->with('status', "{$field->display_name} was deleted.");
    }
}
