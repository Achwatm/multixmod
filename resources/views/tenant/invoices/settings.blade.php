@extends('tenant.layouts.app')

@section('title', 'Invoice settings')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/orders.css', 'resources/css/tenant/invoices.css'])
@endpush

@section('content')
    <div class="page-head">
        <div>
            <h1>Invoice settings</h1>
            <p class="muted">Your company details as the seller, printed on every invoice. Issued invoices keep the details they were issued with.</p>
        </div>
    </div>

    @include('tenant.invoices.partials.tabs', ['tab' => 'settings'])

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @php($value = fn (string $field) => old($field, $settings->{$field}))
    <form method="POST" action="{{ route('tenant.invoices.settings.update') }}" class="card form-card invoice-form inv-settings">
        @csrf
        @method('PUT')

        <h2>Company</h2>
        <div class="field-row">
            <div class="field">
                <label for="company_name">Company name</label>
                <input id="company_name" type="text" name="company_name" value="{{ $value('company_name') }}" required maxlength="255" autocomplete="organization">
                @error('company_name') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="tax_number">Tax number <span class="optional">optional</span></label>
                <input id="tax_number" type="text" name="tax_number" value="{{ $value('tax_number') }}" maxlength="30">
                @error('tax_number') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field-row address-street">
            <div class="field">
                <label for="street">Street</label>
                <input id="street" type="text" name="street" value="{{ $value('street') }}" required maxlength="255" autocomplete="address-line1">
                @error('street') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="building_number">Building no.</label>
                <input id="building_number" type="text" name="building_number" value="{{ $value('building_number') }}" maxlength="20">
                @error('building_number') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="apartment_number">Apartment no.</label>
                <input id="apartment_number" type="text" name="apartment_number" value="{{ $value('apartment_number') }}" maxlength="20">
                @error('apartment_number') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field-row address-city">
            <div class="field">
                <label for="postal_code">Postal code</label>
                <input id="postal_code" type="text" name="postal_code" value="{{ $value('postal_code') }}" required maxlength="20" autocomplete="postal-code">
                @error('postal_code') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="city">City</label>
                <input id="city" type="text" name="city" value="{{ $value('city') }}" required maxlength="100" autocomplete="address-level2">
                @error('city') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="country_code">Country</label>
                <input id="country_code" type="text" name="country_code" value="{{ $value('country_code') }}" required maxlength="2" placeholder="PL">
                @error('country_code') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>
        <div class="field-row">
            <div class="field">
                <label for="email">Email <span class="optional">optional</span></label>
                <input id="email" type="email" name="email" value="{{ $value('email') }}" maxlength="255">
                @error('email') <div class="error">{{ $message }}</div> @enderror
            </div>
            <div class="field">
                <label for="phone">Phone <span class="optional">optional</span></label>
                <input id="phone" type="tel" name="phone" value="{{ $value('phone') }}" maxlength="30">
                @error('phone') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="section">
            <h2>Payment</h2>
            <div class="field-row">
                <div class="field">
                    <label for="bank_account">Bank account <span class="optional">optional</span></label>
                    <input id="bank_account" type="text" name="bank_account" value="{{ $value('bank_account') }}" maxlength="50" placeholder="Like: PL61 1090 1014 0000 0712 1981 2874">
                    <div class="field-hint">Shown under "How to pay" on each invoice.</div>
                    @error('bank_account') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="bank_name">Bank <span class="optional">optional</span></label>
                    <input id="bank_name" type="text" name="bank_name" value="{{ $value('bank_name') }}" maxlength="255">
                    @error('bank_name') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="section">
            <h2>Numbering and terms</h2>
            <div class="field-row">
                <div class="field">
                    <label for="number_prefix">Number prefix</label>
                    <input id="number_prefix" type="text" name="number_prefix" value="{{ $value('number_prefix') }}" required maxlength="10">
                    <div class="field-hint">The next invoice gets <strong>{{ \App\Models\Invoice::nextNumber($settings->number_prefix, now()->year) }}</strong>. Numbers start again at 0001 each year.</div>
                    @error('number_prefix') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="payment_days">Days to pay</label>
                    <input id="payment_days" type="number" name="payment_days" value="{{ $value('payment_days') }}" required min="0" max="365" step="1">
                    <div class="field-hint">Sets the due date of new invoices.</div>
                    @error('payment_days') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="field">
                <label for="footer_note">Footer <span class="optional">optional</span></label>
                <textarea id="footer_note" name="footer_note" rows="3" maxlength="2000" placeholder="Like: Registered in Warsaw, company number 0000123456.">{{ $value('footer_note') }}</textarea>
                @error('footer_note') <div class="error">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="form-actions" style="margin-top: 8px">
            <button type="submit" class="btn">Save settings</button>
        </div>
    </form>
@endsection
