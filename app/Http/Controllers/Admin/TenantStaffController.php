<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StaffRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignTenantStaffRequest;
use App\Models\Staff;
use App\Models\Tenant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class TenantStaffController extends Controller
{
    public function search(Request $request, Tenant $tenant): JsonResponse
    {
        Gate::authorize('update', $tenant);

        $term = trim((string) $request->query('q'));

        if (mb_strlen($term) < 2) {
            return response()->json(['data' => []]);
        }

        $like = '%'.addcslashes($term, '\\%_').'%';

        $staff = Staff::query()
            ->where('role', '!=', StaffRole::Admin->value)
            ->where('is_active', true)
            ->whereDoesntHave('tenants', fn ($query) => $query->whereKey($tenant->getKey()))
            ->where(fn ($query) => $query->where('name', 'like', $like)->orWhere('email', 'like', $like))
            ->orderBy('name')
            ->limit(10)
            ->get();

        return response()->json([
            'data' => $staff->map(fn (Staff $member) => [
                'id' => $member->id,
                'name' => $member->name,
                'email' => $member->email,
                'role' => ucfirst($member->role->value),
            ]),
        ]);
    }

    public function store(AssignTenantStaffRequest $request, Tenant $tenant): RedirectResponse
    {
        $staff = Staff::findOrFail($request->validated('staff_id'));
        $tenant->staff()->syncWithoutDetaching([$staff->id]);

        return redirect()->route('admin.tenants.show', $tenant)->with('status', "{$staff->name} was assigned to {$tenant->name}.");
    }

    public function destroy(Tenant $tenant, Staff $staff): RedirectResponse
    {
        Gate::authorize('update', $tenant);

        $tenant->staff()->detach($staff->id);

        return redirect()->route('admin.tenants.show', $tenant)->with('status', "{$staff->name} was removed from {$tenant->name}.");
    }
}
