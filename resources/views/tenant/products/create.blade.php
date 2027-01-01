@extends('tenant.layouts.app')

@section('title', 'New product')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.products.index') }}" class="back"><x-icon name="back" class="i" /> Products</a>

    <div class="page-head">
        <div>
            <h1>New product</h1>
            <p class="muted">Add a product or service with its price and stock.</p>
        </div>
    </div>

    @include('tenant.products.partials.form', ['action' => route('tenant.products.store'), 'submit' => 'Create product', 'cancel' => route('tenant.products.index')])
@endsection
