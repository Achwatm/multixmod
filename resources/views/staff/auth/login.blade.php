@extends('staff.layouts.guests')

@section('title', 'Log in')

@section('content')
    <h1>Welcome back</h1>
    <p class="muted">Log in to your staff account.</p>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf

        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
            @error('email') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <label class="checkbox">
            <input type="checkbox" name="remember" @checked(old('remember'))>
            Remember me
        </label>

        <div class="actions">
            <a href="{{ route('password.request') }}">Forgot your password?</a>
            <button type="submit" class="btn">Log in</button>
        </div>
    </form>
@endsection
