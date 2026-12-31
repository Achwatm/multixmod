@extends('staff.layouts.app')

@section('title', "{$tenant->name} · Edit {$field->display_name}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/staff/modules.css', 'resources/css/staff/client-fields.css'])
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => 'client-fields'])

    <h2 style="margin: 0 0 16px; font-size: 18px">Edit {{ $field->display_name }}</h2>

    @include('staff.tenants.client-fields.partials.form', ['action' => route('admin.tenants.client-fields.update', [$tenant, $field->id]), 'method' => 'PUT', 'submit' => 'Save changes'])
@endsection
