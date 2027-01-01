<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeleteTicketCategoryRequest;
use App\Http\Requests\Tenant\TicketCategoryRequest;
use App\Models\TicketCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TicketCategoryController extends Controller
{
    public function index(): View|RedirectResponse
    {
        Gate::authorize('viewAny', TicketCategory::class);

        $categories = TicketCategory::query()
            ->withCount('tickets')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($categories->isEmpty() && $categories->currentPage() > 1) {
            return redirect($categories->url($categories->lastPage()));
        }

        return view('tenant.tickets.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        Gate::authorize('create', TicketCategory::class);

        return view('tenant.tickets.categories.create', ['category' => new TicketCategory]);
    }

    public function store(TicketCategoryRequest $request): RedirectResponse
    {
        $category = TicketCategory::create($request->validated());

        return redirect()->route('tenant.tickets.categories.index')->with('status', "{$category->name} was added.");
    }

    public function edit(TicketCategory $category): View
    {
        Gate::authorize('update', $category);

        return view('tenant.tickets.categories.edit', ['category' => $category]);
    }

    public function update(TicketCategoryRequest $request, TicketCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('tenant.tickets.categories.index')->with('status', "{$category->name} was updated.");
    }

    public function destroy(DeleteTicketCategoryRequest $request, TicketCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('tenant.tickets.categories.index')->with('status', "{$category->name} was deleted.");
    }
}
