@extends('tenant.layouts.guest')

@section('title', 'Reset password')

@section('content')
    <h1>Choose a new password</h1>
    <p class="muted">Pick a strong password you don't use anywhere else.</p>

    <form method="POST" action="{{ route('tenant.password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <x-auth.field name="email" type="email" label="Email" icon="mail" :value="old('email', $request->email)" required autofocus autocomplete="username" />
        <x-auth.field name="password" type="password" label="New password" icon="lock" strength required autocomplete="new-password" />
        <x-auth.field name="password_confirmation" type="password" label="Confirm new password" icon="lock" matches="password" required autocomplete="new-password" />

        <button type="submit" class="btn btn-block">Reset password</button>
        <a href="{{ route('tenant.login') }}" class="auth-back"><x-icon name="back" class="btn-icon" /> Back to log in</a>
    </form>
@endsection
