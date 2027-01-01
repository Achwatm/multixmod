@extends('tenant.layouts.guest')

@section('title', 'Forgot password')

@section('content')
    <h1>Forgot password</h1>
    <p class="muted">Enter your email address and we will send you a link to choose a new password.</p>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('tenant.password.email') }}">
        @csrf

        <x-auth.field name="email" type="email" label="Email" icon="mail" :value="old('email')" required autofocus autocomplete="username" />

        <button type="submit" class="btn btn-block">Send reset link</button>
        <a href="{{ route('tenant.login') }}" class="auth-back"><x-icon name="back" class="btn-icon" /> Back to log in</a>
    </form>
@endsection
