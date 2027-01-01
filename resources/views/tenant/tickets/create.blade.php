@extends('tenant.layouts.app')

@section('title', 'New ticket')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/tickets.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.tickets.index') }}" class="back"><x-icon name="back" class="i" /> Tickets</a>

    <div class="page-head">
        <div>
            <h1>New ticket</h1>
            <p class="muted">Describe the problem. We set the due date from the priority.</p>
        </div>
    </div>

    @include('tenant.tickets.partials.form', ['action' => route('tenant.tickets.store'), 'submit' => 'Open ticket', 'cancel' => route('tenant.tickets.index')])
@endsection
