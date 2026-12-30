@extends('tenant.layouts.app')

@section('title', "Edit {$member->name}")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
@endpush

@section('content')
    <a href="{{ route('tenant.users.show', $member) }}" class="back"><x-icon name="back" class="i" /> {{ $member->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit user</h1>
            <p class="muted">Update name, email, role or password.</p>
        </div>
    </div>

    @include('partials.manage.person-form', ['fixedRoleHint' => 'You can only add and edit client accounts.', 'roleHint' => 'Admins manage every account; employees only client accounts.', 'action' => route('tenant.users.update', $member), 'method' => 'PUT', 'submit' => 'Save changes', 'cancel' => route('tenant.users.show', $member)])
@endsection
