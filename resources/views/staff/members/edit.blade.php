@extends('staff.layouts.app')

@section('title', "Edit {$member->name}")

@push('styles')
    @include('staff.tenants.partials.styles')
    @include('staff.members.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.staff.show', $member) }}" class="back"><x-icon name="back" class="i" /> {{ $member->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit staff member</h1>
            <p class="muted">Update name, email, role or password.</p>
        </div>
    </div>

    @include('staff.members.partials.form', ['action' => route('admin.staff.update', $member), 'method' => 'PUT', 'submit' => 'Save changes', 'cancel' => route('admin.staff.show', $member)])
@endsection
