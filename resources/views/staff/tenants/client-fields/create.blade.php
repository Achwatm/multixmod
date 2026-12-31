@extends('staff.layouts.app')

@section('title', "{$tenant->name} · New client field")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
    @include('staff.tenants.client-fields.partials.styles')
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => 'client-fields'])

    <h2 style="margin: 0 0 16px; font-size: 18px">New client field</h2>

    @include('staff.tenants.client-fields.partials.form', ['action' => route('admin.tenants.client-fields.store', $tenant), 'submit' => 'Create field'])
@endsection
