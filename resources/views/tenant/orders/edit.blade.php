@extends('tenant.layouts.app')

@section('title', "Edit {$order->order_number}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/orders.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.orders.show', $order) }}" class="back"><x-icon name="back" class="i" /> {{ $order->order_number }}</a>

    <div class="page-head">
        <div>
            <h1>Edit {{ $order->order_number }} @include('tenant.orders.partials.badges')</h1>
            <p class="muted">The items and prices stay as ordered. Change the status, payment, delivery and notes here.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('tenant.orders.update', $order) }}" class="card form-card order-form order-edit">
        @csrf
        @method('PUT')

        <h2>Status and payment</h2>
        <div class="field-row">
            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" required @disabled($order->status->isFinal())>
                    @foreach (\App\Enums\OrderStatus::placed() as $case)
                        <option value="{{ $case->value }}" @selected(old('status', $order->status->value) === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                @if ($order->status->isFinal())
                    <input type="hidden" name="status" value="{{ $order->status->value }}">
                    <div class="field-hint">A {{ strtolower($order->status->label()) }} order keeps its status.</div>
                @else
                    <div class="field-hint">Cancelling puts the products back in stock.</div>
                @endif
                @error('status') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="payment_status">Payment status</label>
                <select id="payment_status" name="payment_status" required>
                    @foreach (\App\Enums\PaymentStatus::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('payment_status', $order->payment_status->value) === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                @error('payment_status') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="payment_method">Payment method</label>
                <select id="payment_method" name="payment_method">
                    <option value="">Not chosen</option>
                    @foreach (\App\Enums\PaymentMethod::cases() as $case)
                        <option value="{{ $case->value }}" @selected(old('payment_method', $order->payment_method?->value) === $case->value)>{{ $case->label() }}</option>
                    @endforeach
                </select>
                @error('payment_method') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="shipping_total">Shipping ({{ $order->currency->value }}, gross)</label>
                <input id="shipping_total" type="number" name="shipping_total" value="{{ old('shipping_total', $order->shipping_total) }}" min="0" step="0.01" required>
                <div class="field-hint">Added to the order total.</div>
                @error('shipping_total') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="section">
            <h2>Notes</h2>
            <div class="field">
                <label for="customer_notes">From the customer</label>
                <textarea id="customer_notes" name="customer_notes" rows="3" maxlength="5000">{{ old('customer_notes', $order->customer_notes) }}</textarea>
                @error('customer_notes') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="notes">Internal notes</label>
                <textarea id="notes" name="notes" rows="3" maxlength="5000" placeholder="Only admins and employees see these.">{{ old('notes', $order->notes) }}</textarea>
                @error('notes') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="section">
            <h2>Billing address</h2>
            @include('tenant.cart.partials.address', ['key' => 'billing', 'address' => $order->billing_address ?? []])
        </div>

        <div class="section">
            <h2>Delivery address</h2>
            @include('tenant.cart.partials.address', ['key' => 'shipping', 'address' => $order->shipping_address ?? []])
        </div>

        @include('partials.manage.custom-fields-form', ['owner' => $order, 'relation' => 'orderFields'])

        <div class="form-actions" style="margin-top: 8px">
            <button type="submit" class="btn">Save changes</button>
            <a href="{{ route('tenant.orders.show', $order) }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
@endsection
