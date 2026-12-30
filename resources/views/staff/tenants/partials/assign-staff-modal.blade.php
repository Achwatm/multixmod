<dialog class="modal modal-wide" id="assign-staff-modal" aria-labelledby="assign-staff-title" @if ($errors->assignStaff->any()) data-open @endif>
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

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('assign-staff-modal');
            const input = modal.querySelector('[data-staff-search]');
            const rows = modal.querySelector('[data-staff-rows]');
            const template = modal.querySelector('[data-staff-row]');
            const url = @js(route('admin.tenants.staff.search', $tenant));
            let timer;
            let controller;

            const show = (state) => modal.querySelectorAll('[data-state]').forEach((el) => (el.hidden = el.dataset.state !== state));

            const render = (staff) => {
                rows.replaceChildren(...staff.map((member) => {
                    const row = template.content.cloneNode(true);
                    row.querySelector('[data-field="name"]').textContent = member.name;
                    row.querySelector('[data-field="email"]').textContent = member.email;
                    row.querySelector('[data-field="role"]').textContent = member.role;
                    row.querySelector('[data-field="id"]').value = member.id;
                    return row;
                }));
                show(staff.length ? 'results' : 'empty');
            };

            const search = async () => {
                const term = input.value.trim();
                controller?.abort();

                if (term.length < 2) {
                    rows.replaceChildren();
                    show('idle');
                    return;
                }

                controller = new AbortController();
                show('loading');

                try {
                    const response = await fetch(`${url}?q=${encodeURIComponent(term)}`, {
                        headers: { Accept: 'application/json' },
                        signal: controller.signal,
                    });
                    if (! response.ok) throw new Error(response.status);
                    render((await response.json()).data);
                } catch (error) {
                    if (error.name !== 'AbortError') show('error');
                }
            };

            const open = () => {
                input.value = '';
                rows.replaceChildren();
                show('idle');
                modal.showModal();
                input.focus();
            };

            input.addEventListener('input', () => {
                clearTimeout(timer);
                timer = setTimeout(search, 300);
            });
            document.querySelectorAll('[data-open-assign]').forEach((button) => button.addEventListener('click', open));
            modal.querySelector('[data-modal-close]').addEventListener('click', () => modal.close());
            modal.addEventListener('click', (event) => event.target === modal && modal.close());
            document.addEventListener('keydown', (event) => event.key === 'Escape' && modal.open && modal.close());

            if (modal.hasAttribute('data-open')) {
                modal.showModal();
                input.focus();
            }
        })();
    </script>
@endpush
