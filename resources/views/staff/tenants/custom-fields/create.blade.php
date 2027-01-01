@extends('staff.layouts.app')

@section('title', "{$tenant->name} · New {$set->owner()} {$set->noun()}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/staff/modules.css', 'resources/css/staff/custom-fields.css'])
@endpush

@section('content')
    @include('staff.tenants.partials.header', ['tab' => $set->value])

    <h2 style="margin: 0 0 16px; font-size: 18px">New {{ $set->owner() }} {{ $set->noun() }}</h2>

    @include('staff.tenants.custom-fields.partials.form', ['action' => route('admin.tenants.fields.store', [$tenant, $set]), 'submit' => 'Create '.$set->noun()])
@endsection
