@extends('tenant.layouts.app')

@section('title', $order->order_number)

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/orders.css', 'resources/css/tenant/messages.css'])
@endpush

@section('content')
    @php($isAgent = auth()->user()->hasRole(\App\Enums\TenantRole::Admin, \App\Enums\TenantRole::Employee))
    <a href="{{ route('tenant.orders.index') }}" class="back"><x-icon name="back" class="i" /> Orders</a>

    <div class="page-head">
        <div class="order-head">
            <span class="order-mark"><x-icon name="clipboard" class="i" /></span>
            <div>
                <h1>{{ $order->order_number }} @include('tenant.orders.partials.badges')</h1>
                <p class="muted">{{ $order->customerName() }}, placed {{ $order->ordered_at?->format('d M Y, H:i') }}</p>
            </div>
        </div>
        <div class="head-actions">
            @can('delete', $order)
                <button type="button" class="btn btn-secondary" data-delete-open data-id="{{ $order->id }}" data-name="{{ $order->order_number }}" data-action="{{ route('tenant.orders.destroy', $order) }}">
                    <x-icon name="trash" class="i" /> Delete
                </button>
            @endcan
            @can('update', $order)
                <a href="{{ route('tenant.orders.edit', $order) }}" class="btn"><x-icon name="edit" class="i" /> Edit</a>
            @endcan
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <div class="detail-grid">
        <div class="card wide">
            <h2>Items</h2>
            <div class="order-lines">
                <div class="order-line order-line-head">
                    <span>Product</span><span>Quantity</span><span>Unit price</span><span>VAT</span><span>Total</span>
                </div>
                @foreach ($order->items as $item)
                    <div class="order-line">
                        <span class="order-line-name"><strong>{{ $item->name }}</strong><small>{{ $item->sku ? "SKU {$item->sku}" : 'No SKU' }}</small></span>
                        <span class="num" data-label="Quantity">{{ $item->quantityLabel() }} {{ $item->unit }}</span>
                        <span class="num" data-label="Unit price">{{ $order->money($item->unit_price) }}</span>
                        <span class="num" data-label="VAT">{{ rtrim(rtrim($item->tax_rate, '0'), '.') }}%</span>
                        <strong class="num" data-label="Total">{{ $order->money($item->gross_total) }}</strong>
                    </div>
                @endforeach
            </div>
            <div class="order-lines-totals">
                @include('tenant.orders.partials.totals')
            </div>
        </div>

        <div class="card">
            <h2>Details</h2>
            <dl class="facts">
                <dt>Client</dt><dd>{{ $order->client?->name ?? '—' }}</dd>
                <dt>Placed by</dt><dd>{{ $order->creator?->name ?? '—' }}</dd>
                <dt>Payment</dt><dd>{{ $order->payment_method?->label() ?? '—' }}, {{ strtolower($order->payment_status->label()) }}</dd>
                <dt>Currency</dt><dd>{{ $order->currency->value }}</dd>
                @if ($isAgent && $order->updater)
                    <dt>Last change</dt><dd>{{ $order->updater->name }}, {{ $order->updated_at->format('d M Y, H:i') }}</dd>
                @endif
            </dl>
        </div>

        <div class="card">
            <h2>Timeline</h2>
            <ul class="timeline">
                @foreach ([
                    ['Placed', $order->ordered_at],
                    ['Confirmed', $order->confirmed_at],
                    ['Completed', $order->completed_at],
                    ['Cancelled', $order->cancelled_at],
                ] as [$step, $stepAt])
                    @continue($step === 'Cancelled' && ! $stepAt)
                    <li @class(['done' => $stepAt])>
                        <span>{{ $step }}</span>
                        <strong>{{ $stepAt?->format('d M Y, H:i') ?? '—' }}</strong>
                    </li>
                @endforeach
            </ul>
        </div>

        @foreach (['Billing address' => $order->billing_address, 'Delivery address' => $order->shipping_address] as $addressTitle => $address)
            <div class="card">
                <h2>{{ $addressTitle }}</h2>
                @include('tenant.orders.partials.address', ['address' => $address])
            </div>
        @endforeach

        @if ($order->customer_notes || ($isAgent && $order->notes))
            <div class="card wide">
                <h2>Notes</h2>
                @if ($order->customer_notes)
                    <p class="order-note"><span class="muted">From the customer</span>{{ $order->customer_notes }}</p>
                @endif
                @if ($isAgent && $order->notes)
                    <p class="order-note"><span class="muted">Internal</span>{{ $order->notes }}</p>
                @endif
            </div>
        @endif

        @include('partials.manage.custom-fields-card', ['owner' => $order, 'relation' => 'orderFields'])

        @include('tenant.messages.partials.related-card', ['related' => $order])
    </div>

    @can('delete', $order)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Order::class, 'deleteRoute' => 'tenant.orders.destroy', 'deleteBag' => 'deleteOrder', 'deleteNoun' => 'order', 'deleteText' => 'The order is removed from every list and products that were not delivered go back into stock. It stays in the database as deleted. Confirm with your password.'])
    @endcan
@endsection
