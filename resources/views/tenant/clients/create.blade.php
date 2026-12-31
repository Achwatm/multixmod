@extends('tenant.layouts.app')

@section('title', 'New client')

@push('styles')
    @vite(['resources/css/manage/base.css', 'resources/css/manage/people.css', 'resources/css/tenant/clients.css'])
@endpush

@section('content')
    <a href="{{ route('tenant.clients.index') }}" class="back"><x-icon name="back" class="i" /> Clients</a>

    <div class="page-head">
        <div>
            <h1>New client</h1>
            <p class="muted">Add a client with their contact details and address.</p>
        </div>
    </div>

    @include('tenant.clients.partials.form', ['action' => route('tenant.clients.store'), 'submit' => 'Create client', 'cancel' => route('tenant.clients.index')])
@endsection
