@extends('tenant.layouts.guest')

@section('title', 'Confirm password')

@section('content')
    <h1>Confirm password</h1>

    <p class="muted">This is a secure area. Please confirm your password before continuing.</p>

    <form method="POST" action="{{ route('tenant.password.confirm.store') }}">
        @csrf

        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autofocus autocomplete="current-password">
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="actions">
            <a href="{{ route('tenant.dashboard') }}">Cancel</a>
            <button type="submit" class="btn">Confirm</button>
        </div>
    </form>
@endsection
