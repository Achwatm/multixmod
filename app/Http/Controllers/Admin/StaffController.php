<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StaffRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StaffRequest;
use App\Http\Requests\Admin\ToggleStaffStatusRequest;
use App\Models\Staff;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StaffController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', Staff::class);

        $members = Staff::query()
            ->visibleTo($request->user('staff'))
            ->withCount('tenants')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($members->isEmpty() && $members->currentPage() > 1) {
            return redirect($members->url($members->lastPage()));
        }

        return view('staff.members.index', ['members' => $members]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', Staff::class);

        return view('staff.members.create', [
            'member' => new Staff(['role' => StaffRole::Support]),
            'roles' => $request->user('staff')->assignableRoles(),
        ]);
    }

    public function store(StaffRequest $request): RedirectResponse
    {
        $member = Staff::create($request->staffAttributes());

        return redirect()->route('admin.staff.show', $member)->with('status', "{$member->name} was added.");
    }

    public function show(Staff $staff): View
    {
        Gate::authorize('view', $staff);

        return view('staff.members.show', [
            'member' => $staff->load(['tenants' => fn ($query) => $query->orderBy('name')]),
        ]);
    }

    public function edit(Request $request, Staff $staff): View
    {
        Gate::authorize('update', $staff);

        return view('staff.members.edit', [
            'member' => $staff,
            'roles' => $staff->is($request->user('staff')) ? [$staff->role] : $request->user('staff')->assignableRoles(),
        ]);
    }

    public function update(StaffRequest $request, Staff $staff): RedirectResponse
    {
        $staff->update($request->staffAttributes());

        return redirect()->route('admin.staff.show', $staff)->with('status', "{$staff->name} was updated.");
    }

    public function toggleStatus(ToggleStaffStatusRequest $request, Staff $staff): RedirectResponse
    {
        $staff->forceFill(['is_active' => ! $staff->is_active])->save();

        return back()->with('status', $staff->name.($staff->is_active ? ' was activated.' : ' was deactivated and can no longer log in.'));
    }
}
