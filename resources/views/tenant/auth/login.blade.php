@extends('tenant.layouts.guest')

@section('title', 'Log in')

@section('content')
    <h1>Welcome back</h1>
    <p class="muted">Log in to your {{ \App\Models\Tenant::current()->name }} account.</p>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('tenant.login.store') }}">
        @csrf

        <x-auth.field name="email" type="email" label="Email" icon="mail" :value="old('email')" required autofocus autocomplete="username" />
        <x-auth.field name="password" type="password" label="Password" icon="lock" required autocomplete="current-password" />

        <div class="auth-row">
            <label class="checkbox">
                <input type="checkbox" name="remember" @checked(old('remember'))>
                Remember me
            </label>
            <a href="{{ route('tenant.password.request') }}">Forgot your password?</a>
        </div>

        <button type="submit" class="btn btn-block">Log in <x-icon name="arrow-right" class="btn-icon" /></button>
    </form>
@endsection
