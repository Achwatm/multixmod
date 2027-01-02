@extends('tenant.layouts.app')

@section('title', 'Cart')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css', 'resources/css/tenant/orders.css'])
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Cart</h1>
            <p class="muted">Check the products and quantities, then place the order.</p>
        </div>
        <div class="head-actions">
            <a href="{{ route('tenant.products.index') }}" class="btn btn-secondary"><x-icon name="package" class="i" /> Continue shopping</a>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif
    @error('cart') <div class="status status-error">{{ $message }}</div> @enderror

    @if (! $cart || $cart->items->isEmpty())
        <div class="card cart-empty">
            <span class="cart-empty-icon"><x-icon name="cart" /></span>
            <h2>Your cart is empty</h2>
            <p class="muted">Add products from the catalog and they show up here.</p>
            <a href="{{ route('tenant.products.index') }}" class="btn"><x-icon name="package" class="i" /> Browse products</a>
        </div>
    @else
        <div class="order-grid">
            <div class="card cart-lines">
                @foreach ($cart->items as $item)
                    <div class="cart-line">
                        <span class="product-mark"><x-icon name="package" class="i" /></span>
                        <div class="cart-line-name">
                            @if ($item->product)
                                <a href="{{ route('tenant.products.show', $item->product) }}">{{ $item->name }}</a>
                            @else
                                <strong>{{ $item->name }}</strong>
                            @endif
                            <small>{{ $item->sku ? "SKU {$item->sku}, " : '' }}{{ $cart->money($item->unit_price) }} + {{ rtrim(rtrim($item->tax_rate, '0'), '.') }}% VAT each</small>
                        </div>
                        <form method="POST" action="{{ route('tenant.cart.items.update', $item) }}" class="cart-line-qty" data-auto-submit>
                            @csrf
                            @method('PATCH')
                            <label class="visually-hidden" for="qty-{{ $item->id }}">Quantity of {{ $item->name }}</label>
                            <input id="qty-{{ $item->id }}" type="number" name="quantity" value="{{ $item->quantityLabel() }}" min="1" max="9999" step="1" class="cart-qty">
                            <button type="submit" class="btn btn-secondary btn-sm">Update</button>
                        </form>
                        <strong class="cart-line-total">{{ $cart->money($item->gross_total) }}</strong>
                        <form method="POST" action="{{ route('tenant.cart.items.destroy', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="icon-action icon-remove" title="Remove" aria-label="Remove {{ $item->name }}"><x-icon name="trash" class="i" /></button>
                        </form>
                    </div>
                @endforeach
            </div>

            <aside class="card order-summary">
                <h2>Summary</h2>
                @include('tenant.orders.partials.totals', ['order' => $cart])
                <a href="{{ route('tenant.cart.checkout') }}" class="btn btn-block">Checkout <x-icon name="arrow-right" class="i" /></a>
                <p class="muted summary-note">Delivery costs, if any, are added when the order is confirmed.</p>
            </aside>
        </div>
    @endif
@endsection
