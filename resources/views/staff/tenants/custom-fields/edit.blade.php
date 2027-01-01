@extends('staff.layouts.app')

@section('title', "{$tenant->name} · Edit {$field->display_name}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/staff/modules.css', 'resources/css/staff/custom-fields.css'])
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => $set->value])

    <h2 style="margin: 0 0 16px; font-size: 18px">Edit {{ $field->display_name }}</h2>

    @include('staff.tenants.custom-fields.partials.form', ['action' => route('admin.tenants.fields.update', [$tenant, $set, $field->id]), 'method' => 'PUT', 'submit' => 'Save changes'])
@endsection
