@extends('tenant.layouts.app')

@section('title', 'New invoice')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/orders.css', 'resources/css/tenant/invoices.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.invoices.index') }}" class="back"><x-icon name="back" class="i" /> Invoices</a>

    <div class="page-head">
        <div>
            <h1>New invoice</h1>
            <p class="muted">It starts as a draft. It gets its number when you issue it.</p>
        </div>
    </div>

    @include('tenant.invoices.partials.form', ['action' => route('tenant.invoices.store'), 'cancel' => route('tenant.invoices.index')])
@endsection
