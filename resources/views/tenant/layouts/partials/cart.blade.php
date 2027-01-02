@can('buy', \App\Models\Order::class)
    @php($cartCount = \App\Models\Order::cartCount(auth()->user()))
    <a href="{{ route('tenant.cart') }}" @class(['tl-icon-btn', 'tl-cart', 'active' => request()->routeIs('tenant.cart*')]) title="Cart" aria-label="Cart, {{ $cartCount }} {{ \Illuminate\Support\Str::plural('item', $cartCount) }}">
        <x-icon name="cart" class="tl-icon" />
        @if ($cartCount)
            <span class="tl-badge">{{ $cartCount > 99 ? '99+' : $cartCount }}</span>
        @endif
    </a>
@endcan
