@extends('tenant.layouts.app')

@section('title', "Edit {$client->name}")

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/clients.css'])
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
