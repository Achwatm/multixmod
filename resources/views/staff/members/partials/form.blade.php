<form method="POST" action="{{ $action }}" class="card form-card">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="field">
        <label for="name">Name</label>
        <input id="name" type="text" name="name" value="{{ old('name', $member->name) }}" required maxlength="255" autocomplete="off">
        @error('name') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', $member->email) }}" required maxlength="255" autocomplete="off">
        @error('email') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field">
        <label for="role">Role</label>
        @if (count($roles) === 1)
            <input type="hidden" name="role" value="{{ $roles[0]->value }}">
            <div class="fixed-value"><span class="badge">{{ ucfirst($roles[0]->value) }}</span></div>
            <div class="field-hint">{{ $member->is(auth('staff')->user()) ? 'You cannot change your own role.' : 'You can only add and edit support staff.' }}</div>
        @else
            <select id="role" name="role" required>
                @foreach ($roles as $role)
                    <option value="{{ $role->value }}" @selected(old('role', $member->role?->value) === $role->value)>{{ ucfirst($role->value) }}</option>
                @endforeach
            </select>
            <div class="field-hint">Admins can access every tenant; managers and support only the tenants they are assigned to.</div>
        @endif
        @error('role') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="field-row">
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" @if (! $member->exists) required @endif autocomplete="new-password">
            @if ($member->exists) <div class="field-hint">Leave empty to keep the current password.</div> @endif
            @error('password') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" @if (! $member->exists) required @endif autocomplete="new-password">
        </div>
    </div>

    <div class="form-actions" style="margin-top: 8px">
        <button type="submit" class="btn">{{ $submit }}</button>
        <a href="{{ $cancel }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
