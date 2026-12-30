<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\TenantRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\ToggleUserStatusRequest;
use App\Http\Requests\Tenant\UserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        Gate::authorize('viewAny', User::class);

        $users = User::query()
            ->visibleTo($request->user())
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($users->isEmpty() && $users->currentPage() > 1) {
            return redirect($users->url($users->lastPage()));
        }

        return view('tenant.users.index', ['users' => $users]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        $member = new User;
        $member->role = TenantRole::Client;

        return view('tenant.users.create', [
            'member' => $member,
            'roles' => $request->user()->assignableRoles(),
        ]);
    }

    public function store(UserRequest $request): RedirectResponse
    {
        $member = new User($request->userAttributes());
        $member->forceFill(['role' => $request->role()])->save();

        return redirect()->route('tenant.users.show', $member)->with('status', "{$member->name} was added.");
    }

    public function show(User $user): View
    {
        Gate::authorize('view', $user);

        return view('tenant.users.show', ['member' => $user]);
    }

    public function edit(Request $request, User $user): View
    {
        Gate::authorize('update', $user);

        return view('tenant.users.edit', [
            'member' => $user,
            'roles' => $user->is($request->user()) ? [$user->role] : $request->user()->assignableRoles(),
        ]);
    }

    public function update(UserRequest $request, User $user): RedirectResponse
    {
        $user->fill($request->userAttributes())->forceFill(['role' => $request->role()])->save();

        return redirect()->route('tenant.users.show', $user)->with('status', "{$user->name} was updated.");
    }

    public function toggleStatus(ToggleUserStatusRequest $request, User $user): RedirectResponse
    {
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('status', $user->name.($user->is_active ? ' was activated.' : ' was deactivated and can no longer log in.'));
    }
}
