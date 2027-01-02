<span class="badge order-{{ $order->status->value }}">{{ $order->status->label() }}</span>
<span class="badge pay-{{ $order->payment_status->value }}">{{ $order->payment_status->label() }}</span>
