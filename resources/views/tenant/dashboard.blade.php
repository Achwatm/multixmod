@extends('tenant.layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php($user = auth('web')->user())

    <h1>Welcome, {{ $user->name }} <span class="badge">{{ ucfirst($user->role->value) }}</span></h1>

    <div class="card">
        <h2>{{ $tenant->name }}</h2>
        <p class="muted">You are signed in to the {{ $tenant->name }} portal as {{ $user->email }}.</p>
    </div>
@endsection
