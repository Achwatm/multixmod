@extends('tenant.layouts.app')

@section('title', "Edit {$product->name}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/products.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.products.show', $product) }}" class="back"><x-icon name="back" class="i" /> {{ $product->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit product</h1>
            <p class="muted">Update details, pricing or stock.</p>
        </div>
    </div>

    @include('tenant.products.partials.form', ['action' => route('tenant.products.update', $product), 'method' => 'PUT', 'submit' => 'Save changes', 'cancel' => route('tenant.products.show', $product)])
@endsection
