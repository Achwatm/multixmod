@extends('tenant.layouts.app')

@section('title', 'Products')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css'])
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Products <span class="badge">{{ $products->total() }}</span></h1>
            <p class="muted">Products and services you sell.</p>
        </div>
        @can('create', \App\Models\Product::class)
            <div class="head-actions">
                <a href="{{ route('tenant.products.create') }}" class="btn"><x-icon name="plus" class="i" /> New product</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @error('cart') <div class="status status-error">{{ $message }}</div> @enderror

    @include('tenant.products.partials.tabs', ['tab' => 'products'])
    @php($canBuy = auth()->user()->can('buy', \App\Models\Order::class))

    <div class="card t-list">
        @if ($products->isEmpty())
            <p class="empty">No products yet.</p>
        @else
            <div @class(['t-row', 'p-row', 't-head', 'buy' => $canBuy])>
                <span>Product</span>
                <span>Category</span>
                <span>Type</span>
                <span>Price</span>
                <span>Stock</span>
                <span></span>
            </div>

            @foreach ($products as $product)
                <div @class(['t-row', 'p-row', 'buy' => $canBuy])>
                    <div class="t-name">
                        <span class="product-mark"><x-icon name="package" class="i" /></span>
                        <div style="min-width: 0">
                            <a href="{{ route('tenant.products.show', $product) }}">{{ $product->name }}</a>
                            <small>{{ $product->sku ? "SKU {$product->sku}" : 'No SKU' }}</small>
                        </div>
                    </div>
                    <div class="t-cell">{{ $product->category?->name ?? '—' }}</div>
                    <div class="t-cell"><span class="badge">{{ $product->type->label() }}</span></div>
                    <div class="t-cell num">{{ $product->money($product->price) }}</div>
                    <div class="t-cell num">{{ $product->stock_quantity }}</div>
                    <div class="row-actions">
                    @if ($canBuy)
                        @include('tenant.products.partials.add-to-cart', ['product' => $product, 'compact' => true])
                    @endif
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $product->name }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('tenant.products.show', $product) }}"><x-icon name="eye" class="i" /> Show</a>
                            @can('update', $product)
                                <a href="{{ route('tenant.products.edit', $product) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('delete', $product)
                                <button type="button" class="danger" data-delete-open data-id="{{ $product->id }}" data-name="{{ $product->name }}" data-action="{{ route('tenant.products.destroy', $product) }}">
                                    <x-icon name="trash" class="i" /> Delete
                                </button>
                            @endcan
                        </div>
                    </details>
                    </div>
                </div>
            @endforeach
        @endif
    </div>

    {{ $products->links('partials.pagination') }}

    @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Product::class, 'deleteRoute' => 'tenant.products.destroy', 'deleteBag' => 'deleteProduct', 'deleteNoun' => 'product', 'deleteText' => 'This permanently deletes the product and its attribute values. It cannot be undone. Confirm with your password.'])
@endsection
