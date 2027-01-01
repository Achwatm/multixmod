@extends('tenant.layouts.guest')

@section('title', 'Confirm password')

@section('content')
    <h1>Confirm password</h1>
    <p class="muted">This is a secure area. Please confirm your password before continuing.</p>

    <form method="POST" action="{{ route('tenant.password.confirm.store') }}">
        @csrf

        <x-auth.field name="password" type="password" label="Password" icon="lock" required autofocus autocomplete="current-password" />

        <button type="submit" class="btn btn-block">Confirm</button>
        <a href="{{ route('tenant.dashboard') }}" class="auth-back"><x-icon name="back" class="btn-icon" /> Cancel</a>
    </form>
@endsection
