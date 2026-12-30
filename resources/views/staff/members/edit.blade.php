@extends('staff.layouts.app')

@section('title', "Edit {$member->name}")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
@endpush

@section('content')
    <a href="{{ route('admin.staff.show', $member) }}" class="back"><x-icon name="back" class="i" /> {{ $member->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit staff member</h1>
            <p class="muted">Update name, email, role or password.</p>
        </div>
    </div>

    @include('partials.manage.person-form', ['fixedRoleHint' => 'You can only add and edit support staff.', 'roleHint' => 'Admins can access every tenant; managers and support only the tenants they are assigned to.', 'action' => route('admin.staff.update', $member), 'method' => 'PUT', 'submit' => 'Save changes', 'cancel' => route('admin.staff.show', $member)])
@endsection
