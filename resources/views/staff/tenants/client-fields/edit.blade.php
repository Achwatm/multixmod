@extends('staff.layouts.app')

@section('title', "{$tenant->name} · Edit {$field->display_name}")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('staff.modules.partials.styles')
    @include('staff.tenants.client-fields.partials.styles')
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => 'client-fields'])

    <h2 style="margin: 0 0 16px; font-size: 18px">Edit {{ $field->display_name }}</h2>

    @include('staff.tenants.client-fields.partials.form', ['action' => route('admin.tenants.client-fields.update', [$tenant, $field->id]), 'method' => 'PUT', 'submit' => 'Save changes'])
@endsection
