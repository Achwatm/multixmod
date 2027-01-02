@extends('tenant.layouts.app')

@section('title', 'Checkout')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css', 'resources/css/tenant/orders.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.cart') }}" class="back"><x-icon name="back" class="i" /> Cart</a>

    <div class="page-head">
        <div>
            <h1>Checkout</h1>
            <p class="muted">Where the order goes and how it will be paid.</p>
        </div>
    </div>

    @error('stock') <div class="status status-error">{{ $message }}</div> @enderror

    <form method="POST" action="{{ route('tenant.cart.place') }}" class="order-grid">
        @csrf

        <div class="card form-card order-form">
            @if ($clients)
                <h2>Ordering for</h2>
                <div class="field">
                    <label for="client_id">Client <span class="optional">optional</span></label>
                    <select id="client_id" name="client_id">
                        <option value="">Nobody in particular</option>
                        @foreach ($clients as $client)
                            <option value="{{ $client->id }}" @selected((string) old('client_id') === (string) $client->id)>{{ $client->name }}{{ $client->company_name ? " ({$client->company_name})" : '' }}</option>
                        @endforeach
                    </select>
                    <div class="field-hint">With a client chosen, an empty billing address uses the client's address.</div>
                    @error('client_id') <div class="error">{{ $message }}</div> @enderror
                </div>
            @endif

            <div @class(['section' => $clients])>
                <h2>Billing address</h2>
                @include('tenant.cart.partials.address', ['key' => 'billing', 'address' => ['name' => auth()->user()->name], 'required' => ! $clients])
            </div>

            <div class="section">
                <h2>Delivery address</h2>
                <label class="checkbox same-address">
                    <input type="hidden" name="same_as_billing" value="0">
                    <input type="checkbox" name="same_as_billing" value="1" @checked(old('same_as_billing', '1') === '1')>
                    Deliver to the billing address
                </label>
                <div class="shipping-fields">
                    @include('tenant.cart.partials.address', ['key' => 'shipping', 'address' => []])
                </div>
            </div>

            <div class="section">
                <h2>Payment</h2>
                <div class="pay-options" role="radiogroup" aria-label="Payment method">
                    @foreach ($paymentMethods as $method)
                        <label class="pay-option">
                            <input type="radio" name="payment_method" value="{{ $method->value }}" @checked(old('payment_method', \App\Enums\PaymentMethod::BankTransfer->value) === $method->value)>
                            <span>{{ $method->label() }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="section">
                <h2>Notes</h2>
                <div class="field">
                    <label for="customer_notes">Notes for us <span class="optional">optional</span></label>
                    <textarea id="customer_notes" name="customer_notes" rows="3" maxlength="5000" placeholder="Delivery hours, a purchase order number, anything we should know.">{{ old('customer_notes') }}</textarea>
                    @error('customer_notes') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>

            @include('partials.manage.custom-fields-form', ['owner' => $cart, 'relation' => 'orderFields'])
        </div>

        <aside class="card order-summary">
            <h2>Your order</h2>
            <ul class="summary-items">
                @foreach ($cart->items as $item)
                    <li><span>{{ $item->quantityLabel() }} &times; {{ $item->name }}</span><strong>{{ $cart->money($item->gross_total) }}</strong></li>
                @endforeach
            </ul>
            @include('tenant.orders.partials.totals', ['order' => $cart])
            <button type="submit" class="btn btn-block">Place order</button>
            <p class="muted summary-note">Placing the order reserves the products from stock. We confirm it and add delivery costs, if any.</p>
        </aside>
    </form>
@endsection
