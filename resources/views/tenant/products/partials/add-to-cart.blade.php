{{-- Expects $product; $quantity adds a quantity field, $compact shows only the icon. --}}
@php($soldOut = $product->type === \App\Enums\ProductType::Physical && $product->stock_quantity < 1)
<form method="POST" action="{{ route('tenant.cart.add') }}" class="add-to-cart">
    @csrf
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    @if ($quantity ?? false)
        <label class="visually-hidden" for="quantity-{{ $product->id }}">Quantity</label>
        <input id="quantity-{{ $product->id }}" type="number" name="quantity" value="1" min="1" max="{{ $product->type === \App\Enums\ProductType::Physical ? max(1, $product->stock_quantity) : 9999 }}" step="1" class="cart-qty" @disabled($soldOut)>
    @endif
    @if ($compact ?? false)
        <button type="submit" class="icon-action" title="{{ $soldOut ? 'Out of stock' : 'Add to cart' }}" aria-label="{{ $soldOut ? "{$product->name} is out of stock" : "Add {$product->name} to cart" }}" @disabled($soldOut)><x-icon name="cart" class="i" /></button>
    @else
        <button type="submit" class="btn" @disabled($soldOut)><x-icon name="cart" class="i" /> {{ $soldOut ? 'Out of stock' : 'Add to cart' }}</button>
    @endif
</form>
