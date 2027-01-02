@extends('tenant.layouts.app')

@section('title', $product->name)

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.products.index') }}" class="back"><x-icon name="back" class="i" /> Products</a>

    <div class="page-head">
        <div class="product-head">
            <span class="product-mark"><x-icon name="package" class="i" /></span>
            <div>
                <h1>{{ $product->name }} <span class="badge">{{ $product->type->label() }}</span></h1>
                <p class="muted">{{ $product->category?->name ?? 'No category' }}</p>
            </div>
        </div>
        <div class="head-actions">
            @can('delete', $product)
                <button type="button" class="btn btn-secondary" data-delete-open data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-action="{{ route('tenant.products.destroy', $product) }}">
                    <x-icon name="trash" class="i" /> Delete
                </button>
            @endcan
            @can('update', $product)
                <a href="{{ route('tenant.products.edit', $product) }}" @class(['btn', 'btn-secondary' => auth()->user()->can('buy', \App\Models\Order::class)])><x-icon name="edit" class="i" /> Edit</a>
            @endcan
            @can('buy', \App\Models\Order::class)
                @include('tenant.products.partials.add-to-cart', ['product' => $product, 'quantity' => true])
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @error('cart') <div class="status status-error">{{ $message }}</div> @enderror

    <div class="detail-grid">
        <div class="card">
            <h2>Details</h2>
            <dl class="facts">
                <dt>SKU</dt><dd>{{ $product->sku ?? '—' }}</dd>
                <dt>Barcode</dt><dd class="num">{{ $product->barcode ?? '—' }}</dd>
                <dt>Category</dt><dd>{{ $product->category?->name ?? '—' }}</dd>
                <dt>Type</dt><dd>{{ $product->type->label() }}</dd>
                <dt>Stock</dt><dd class="num">{{ $product->stock_quantity }}</dd>
                @can('update', $product)
                    <dt>Slug</dt><dd><code class="db">{{ $product->slug }}</code></dd>
                @endcan
                <dt>Added</dt><dd>{{ $product->created_at?->format('d M Y, H:i') }}</dd>
                <dt>Updated</dt><dd>{{ $product->updated_at?->format('d M Y, H:i') }}</dd>
            </dl>
        </div>

        <div class="card">
            <h2>Pricing</h2>
            <dl class="facts">
                <dt>Price</dt><dd class="num">{{ $product->money($product->price) }}</dd>
                <dt>VAT</dt><dd class="num">{{ rtrim(rtrim($product->tax_rate, '0'), '.') }}%</dd>
                <dt>Price incl. VAT</dt><dd class="num">{{ $product->money($product->grossPrice()) }}</dd>
                @can('update', $product)
                    <dt>Purchase price</dt><dd class="num">{{ $product->money($product->purchase_price) ?? '—' }}</dd>
                    <dt>Margin</dt><dd class="num">{{ $product->money($product->margin()) ?? '—' }}</dd>
                @endcan
                <dt>Currency</dt><dd>{{ $product->currency->value }}</dd>
            </dl>
        </div>

        <div class="card wide">
            <h2>Description</h2>
            @if ($product->description)
                <p class="product-description">{{ $product->description }}</p>
            @else
                <p class="muted" style="margin: 0">No description yet.</p>
            @endif
        </div>

        @include('partials.manage.custom-fields-card', ['owner' => $product, 'relation' => 'productAttributes'])
    </div>

    @can('delete', $product)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Product::class, 'deleteRoute' => 'tenant.products.destroy', 'deleteBag' => 'deleteProduct', 'deleteNoun' => 'product', 'deleteText' => 'This permanently deletes the product and its attribute values. It cannot be undone. Confirm with your password.'])
    @endcan
@endsection
