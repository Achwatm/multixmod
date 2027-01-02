<nav class="page-tabs" aria-label="Product sections">
    <a href="{{ route('tenant.products.index') }}" @class(['active' => $tab === 'products']) @if ($tab === 'products') aria-current="page" @endif><x-icon name="package" class="i" /> Products</a>
    @can('viewAny', \App\Models\ProductCategory::class)
        <a href="{{ route('tenant.products.categories.index') }}" @class(['active' => $tab === 'categories']) @if ($tab === 'categories') aria-current="page" @endif><x-icon name="tag" class="i" /> Categories</a>
    @endcan
</nav>
