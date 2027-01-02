@extends('tenant.layouts.app')

@section('title', 'Edit draft invoice')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/orders.css', 'resources/css/tenant/invoices.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.invoices.show', $invoice) }}" class="back"><x-icon name="back" class="i" /> Draft invoice</a>

    <div class="page-head">
        <div>
            <h1>Edit draft invoice</h1>
            <p class="muted">{{ $invoice->order ? "Made from {$invoice->order->order_number}. " : '' }}It gets its number when you issue it.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @include('tenant.invoices.partials.form', ['action' => route('tenant.invoices.update', $invoice), 'method' => 'PUT', 'cancel' => route('tenant.invoices.show', $invoice)])
@endsection
