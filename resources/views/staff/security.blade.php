@extends('staff.layouts.app')

@section('title', 'Security')

@section('content')
    @php($staff = auth('staff')->user())

    <h1>Security</h1>

    <div class="card">
        <h2>Profile information</h2>
        <p class="muted">Update your name and email address.</p>

        @if (session('status') === 'profile-information-updated')
            <div class="status">Profile updated.</div>
        @endif

        <form method="POST" action="{{ route('user-profile-information.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $staff->name) }}" required autocomplete="name">
                @error('name', 'updateProfileInformation') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $staff->email) }}" required autocomplete="username">
                @error('email', 'updateProfileInformation') <div class="error">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn">Save</button>
        </form>
    </div>

    <div class="card">
        <h2>Change password</h2>
        <p class="muted">Use a long, unique password to keep your account secure.</p>

        @if (session('status') === 'password-updated')
            <div class="status">Password updated.</div>
        @endif

        <form method="POST" action="{{ route('user-password.update') }}">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="current_password">Current password</label>
                <input id="current_password" type="password" name="current_password" required autocomplete="current-password">
                @error('current_password', 'updatePassword') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password">New password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password">
                @error('password', 'updatePassword') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
            </div>

            <button type="submit" class="btn">Update password</button>
        </form>
    </div>
@endsection
