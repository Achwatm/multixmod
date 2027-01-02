@extends('tenant.layouts.app')

@section('title', 'Orders')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/orders.css'])
@endpush

@section('content')
    @php($isAgent = auth()->user()->hasRole(\App\Enums\TenantRole::Admin, \App\Enums\TenantRole::Employee))

    <div class="page-head">
        <div>
            <h1>Orders <span class="badge">{{ $counts->sum() }}</span></h1>
            <p class="muted">{{ $isAgent ? 'Every order placed in the portal.' : 'Your orders and their status.' }}</p>
        </div>
        @can('buy', \App\Models\Order::class)
            <div class="head-actions">
                <a href="{{ route('tenant.products.index') }}" class="btn"><x-icon name="cart" class="i" /> Shop products</a>
            </div>
        @endcan
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <nav class="status-filter" aria-label="Filter by status">
        <a href="{{ route('tenant.orders.index') }}" @class(['active' => ! $status])>All <small>{{ $counts->sum() }}</small></a>
        @foreach (\App\Enums\OrderStatus::placed() as $case)
            <a href="{{ route('tenant.orders.index', ['status' => $case->value]) }}" @class(['active' => $status === $case])>{{ $case->label() }} <small>{{ $counts[$case->value] ?? 0 }}</small></a>
        @endforeach
    </nav>

    <div class="card t-list">
        @if ($orders->isEmpty())
            <p class="empty">{{ $status ? 'No orders with this status.' : 'No orders yet. Orders show up here once they are placed from the cart.' }}</p>
        @else
            <div class="t-row o-row t-head">
                <span>Order</span>
                <span>Items</span>
                <span>Status</span>
                <span>Payment</span>
                <span>Total</span>
                <span>Placed</span>
                <span></span>
            </div>

            @foreach ($orders as $order)
                <div class="t-row o-row">
                    <div class="t-name">
                        <span class="order-mark"><x-icon name="clipboard" class="i" /></span>
                        <div style="min-width: 0">
                            <a href="{{ route('tenant.orders.show', $order) }}">{{ $order->order_number }}</a>
                            <small>{{ $order->customerName() }}</small>
                        </div>
                    </div>
                    <div class="t-cell">{{ $order->items_count }} {{ \Illuminate\Support\Str::plural('line', $order->items_count) }}</div>
                    <div class="t-cell keep"><span class="badge order-{{ $order->status->value }}">{{ $order->status->label() }}</span></div>
                    <div class="t-cell keep"><span class="badge pay-{{ $order->payment_status->value }}">{{ $order->payment_status->label() }}</span></div>
                    <div class="t-cell num keep">{{ $order->money($order->total) }}</div>
                    <div class="t-cell muted" title="{{ $order->ordered_at?->format('d M Y, H:i') }}">{{ $order->ordered_at?->format('d M Y') ?? '—' }}</div>
                    <details class="dropdown">
                        <summary aria-label="Actions for {{ $order->order_number }}"><x-icon name="more" class="i" /></summary>
                        <div class="dropdown-menu">
                            <a href="{{ route('tenant.orders.show', $order) }}"><x-icon name="eye" class="i" /> Show</a>
                            @can('update', $order)
                                <a href="{{ route('tenant.orders.edit', $order) }}"><x-icon name="edit" class="i" /> Edit</a>
                            @endcan
                            @can('delete', $order)
                                <button type="button" class="danger" data-delete-open data-id="{{ $order->id }}" data-name="{{ $order->order_number }}" data-action="{{ route('tenant.orders.destroy', $order) }}">
                                    <x-icon name="trash" class="i" /> Delete
                                </button>
                            @endcan
                        </div>
                    </details>
                </div>
            @endforeach
        @endif
    </div>

    {{ $orders->links('partials.pagination') }}

    @if ($isAgent)
        @include('partials.manage.delete-modal', ['deleteModel' => \App\Models\Order::class, 'deleteRoute' => 'tenant.orders.destroy', 'deleteBag' => 'deleteOrder', 'deleteNoun' => 'order', 'deleteText' => 'The order is removed from every list and products that were not delivered go back into stock. It stays in the database as deleted. Confirm with your password.'])
    @endif
@endsection
