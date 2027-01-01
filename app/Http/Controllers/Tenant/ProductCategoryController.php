<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeleteProductCategoryRequest;
use App\Http\Requests\Tenant\ProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View|RedirectResponse
    {
        Gate::authorize('viewAny', ProductCategory::class);

        $categories = ProductCategory::query()
            ->withCount('products')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($categories->isEmpty() && $categories->currentPage() > 1) {
            return redirect($categories->url($categories->lastPage()));
        }

        return view('tenant.products.categories.index', ['categories' => $categories]);
    }

    public function create(): View
    {
        Gate::authorize('create', ProductCategory::class);

        return view('tenant.products.categories.create', ['category' => new ProductCategory]);
    }

    public function store(ProductCategoryRequest $request): RedirectResponse
    {
        $category = ProductCategory::create($request->validated());

        return redirect()->route('tenant.products.categories.index')->with('status', "{$category->name} was added.");
    }

    public function edit(ProductCategory $category): View
    {
        Gate::authorize('update', $category);

        return view('tenant.products.categories.edit', ['category' => $category]);
    }

    public function update(ProductCategoryRequest $request, ProductCategory $category): RedirectResponse
    {
        $category->update($request->validated());

        return redirect()->route('tenant.products.categories.index')->with('status', "{$category->name} was updated.");
    }

    public function destroy(DeleteProductCategoryRequest $request, ProductCategory $category): RedirectResponse
    {
        $category->delete();

        return redirect()->route('tenant.products.categories.index')->with('status', "{$category->name} was deleted.");
    }
}
