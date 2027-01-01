<?php

namespace App\Http\Controllers\Tenant;

use App\Enums\Currency;
use App\Enums\ProductType;
use App\Http\Controllers\Controller;
use App\Http\Requests\Tenant\DeleteProductRequest;
use App\Http\Requests\Tenant\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View|RedirectResponse
    {
        Gate::authorize('viewAny', Product::class);

        $products = Product::query()
            ->with('category')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        if ($products->isEmpty() && $products->currentPage() > 1) {
            return redirect($products->url($products->lastPage()));
        }

        return view('tenant.products.index', ['products' => $products]);
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('tenant.products.create', [
            'product' => new Product(['type' => ProductType::Physical, 'currency' => Currency::PLN, 'tax_rate' => '23.00', 'stock_quantity' => 0]),
            'categories' => ProductCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($request->validated());

        return redirect()->route('tenant.products.show', $product)->with('status', "{$product->name} was added.");
    }

    public function show(Product $product): View
    {
        Gate::authorize('view', $product);

        return view('tenant.products.show', ['product' => $product->load('category')]);
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('tenant.products.edit', [
            'product' => $product,
            'categories' => ProductCategory::query()->orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($request->validated());

        return redirect()->route('tenant.products.show', $product)->with('status', "{$product->name} was updated.");
    }

    public function destroy(DeleteProductRequest $request, Product $product): RedirectResponse
    {
        $product->delete();

        return redirect()->route('tenant.products.index')->with('status', "{$product->name} was deleted.");
    }
}
