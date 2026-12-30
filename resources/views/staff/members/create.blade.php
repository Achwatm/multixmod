@extends('staff.layouts.app')

@section('title', 'New staff member')

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
@endpush

@section('content')
    <a href="{{ route('admin.staff.index') }}" class="back"><x-icon name="back" class="i" /> Staff</a>

    <div class="page-head">
        <div>
            <h1>New staff member</h1>
            <p class="muted">Add a staff member. They can log in right away with the password you set.</p>
        </div>
    </div>

    @include('partials.manage.person-form', ['fixedRoleHint' => 'You can only add and edit support staff.', 'roleHint' => 'Admins can access every tenant; managers and support only the tenants they are assigned to.', 'action' => route('admin.staff.store'), 'submit' => 'Create staff member', 'cancel' => route('admin.staff.index')])
@endsection
