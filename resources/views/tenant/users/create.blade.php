@extends('tenant.layouts.app')

@section('title', 'New user')

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
@endpush

@section('content')
    <a href="{{ route('tenant.users.index') }}" class="back"><x-icon name="back" class="i" /> Users</a>

    <div class="page-head">
        <div>
            <h1>New user</h1>
            <p class="muted">Add a user. They can log in right away with the password you set.</p>
        </div>
    </div>

    @include('partials.manage.person-form', ['fixedRoleHint' => 'You can only add and edit client accounts.', 'roleHint' => 'Admins manage every account; employees only client accounts.', 'action' => route('tenant.users.store'), 'submit' => 'Create user', 'cancel' => route('tenant.users.index')])
@endsection
