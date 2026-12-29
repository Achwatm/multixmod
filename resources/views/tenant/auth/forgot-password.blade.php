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

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="actions">
            <a href="{{ route('tenant.login') }}">Back to log in</a>
            <button type="submit" class="btn">Send reset link</button>
        </div>
    </form>
@endsection
