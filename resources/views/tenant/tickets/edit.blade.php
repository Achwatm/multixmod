@extends('tenant.layouts.app')

@section('title', "Edit {$ticket->ticket_number}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/tickets.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.tickets.show', $ticket) }}" class="back"><x-icon name="back" class="i" /> {{ $ticket->ticket_number }}</a>

    <div class="page-head">
        <div>
            <h1>Edit ticket</h1>
            <p class="muted">Update the details, assignment or status.</p>
        </div>
    </div>

    @include('tenant.tickets.partials.form', ['action' => route('tenant.tickets.update', $ticket), 'method' => 'PUT', 'submit' => 'Save changes', 'cancel' => route('tenant.tickets.show', $ticket)])
@endsection
