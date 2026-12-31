<dialog class="modal modal-wide" id="assign-staff-modal" aria-labelledby="assign-staff-title" data-search-url="{{ route('admin.tenants.staff.search', $tenant) }}" @if ($errors->assignStaff->any()) data-open @endif>
    <div class="modal-title modal-title-accent">
        <x-icon name="user-plus" class="i" />
        <h2 id="assign-staff-title">Assign staff to {{ $tenant->name }}</h2>
    </div>
    <p class="muted">Search managers and support staff by name or email. Admins already have access to every tenant.</p>

    <label class="staff-search">
        <x-icon name="search" class="i" />
        <input type="search" placeholder="Search by name or email" autocomplete="off" spellcheck="false" aria-label="Search staff" data-staff-search>
    </label>
    @error('staff_id', 'assignStaff') <div class="error">{{ $message }}</div> @enderror

    <div class="staff-results" aria-live="polite">
        <p class="staff-state" data-state="idle">Start typing at least 2 characters to find staff members.</p>
        <p class="staff-state" data-state="loading" hidden><span class="spinner" aria-hidden="true"></span> Searching…</p>
        <p class="staff-state" data-state="empty" hidden>No matching staff members, or they are already assigned.</p>
        <p class="staff-state" data-state="error" hidden>The search failed. Please try again.</p>
        <table class="staff-table" data-state="results" hidden>
            <thead><tr><th>Name</th><th>Email</th><th>Role</th><th></th></tr></thead>
            <tbody data-staff-rows></tbody>
        </table>
    </div>

    <template data-staff-row>
        <tr>
            <td data-field="name"></td>
            <td class="muted" data-field="email"></td>
            <td><span class="badge" data-field="role"></span></td>
            <td>
                <form method="POST" action="{{ route('admin.tenants.staff.store', $tenant) }}">
                    @csrf
                    <input type="hidden" name="staff_id" data-field="id">
                    <button type="submit" class="btn btn-sm">Assign</button>
                </form>
            </td>
        </tr>
    </template>

    <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-modal-close>Close</button>
    </div>
</dialog>
