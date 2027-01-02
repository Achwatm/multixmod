<dl class="totals">
    <dt>Subtotal</dt><dd>{{ $order->money($order->subtotal) }}</dd>
    @if ((float) $order->discount_total > 0)
        <dt>Discount</dt><dd>&minus;{{ $order->money($order->discount_total) }}</dd>
    @endif
    <dt>VAT</dt><dd>{{ $order->money($order->tax_total) }}</dd>
    @if ((float) $order->shipping_total > 0 || ! $order->isCart())
        <dt>Shipping</dt><dd>{{ $order->money($order->shipping_total) }}</dd>
    @endif
    <dt class="grand">Total</dt><dd class="grand">{{ $order->money($order->total) }}</dd>
</dl>
