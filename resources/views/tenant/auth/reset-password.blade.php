@extends('tenant.layouts.guest')

@section('title', 'Reset password')

@section('content')
    <h1>Choose a new password</h1>
    <p class="muted">Pick a strong password you don't use anywhere else.</p>

    <form method="POST" action="{{ route('tenant.password.update') }}">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="password">New password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Confirm new password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
        </div>

        <div class="actions">
            <a href="{{ route('tenant.login') }}">Back to log in</a>
            <button type="submit" class="btn">Reset password</button>
        </div>
    </form>
@endsection
