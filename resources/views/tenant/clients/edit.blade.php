@extends('tenant.layouts.app')

@section('title', "Edit {$client->name}")

@push('styles')
    @include('partials.manage.styles')
    @include('partials.manage.people-styles')
    @include('tenant.clients.partials.styles')
@endpush

@section('content')
    <a href="{{ route('tenant.clients.show', $client) }}" class="back"><x-icon name="back" class="i" /> {{ $client->name }}</a>

    <div class="page-head">
        <div>
            <h1>Edit client</h1>
            <p class="muted">Update contact details, company or address.</p>
        </div>
    </div>

    @include('tenant.clients.partials.form', ['action' => route('tenant.clients.update', $client), 'method' => 'PUT', 'submit' => 'Save changes', 'cancel' => route('tenant.clients.show', $client)])
@endsection
