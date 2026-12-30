@extends('staff.layouts.app')

@section('title', 'New staff member')

@push('styles')
    @include('staff.tenants.partials.styles')
    @include('staff.members.partials.styles')
@endpush

@section('content')
    <a href="{{ route('admin.staff.index') }}" class="back"><x-icon name="back" class="i" /> Staff</a>

    <div class="page-head">
        <div>
            <h1>New staff member</h1>
            <p class="muted">Add a staff member. They can log in right away with the password you set.</p>
        </div>
    </div>

    @include('staff.members.partials.form', ['action' => route('admin.staff.store'), 'submit' => 'Create staff member', 'cancel' => route('admin.staff.index')])
@endsection
