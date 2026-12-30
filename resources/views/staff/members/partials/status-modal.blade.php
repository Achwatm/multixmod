@php($reopen = $errors->toggleStaff->any() && old('status_member'))
@php($reopenMember = $reopen ? \App\Models\Staff::find(old('status_member')) : null)
@php($reopenMember = $reopenMember && auth('staff')->user()->can('toggleStatus', $reopenMember) ? $reopenMember : null)
<dialog class="modal" id="staff-status-modal" aria-labelledby="staff-status-title" @if ($reopenMember) data-open @endif>
    <form method="POST" action="{{ $reopenMember ? route('admin.staff.status', $reopenMember) : '' }}" data-status-form>
        @csrf
        @method('PATCH')
        <input type="hidden" name="status_member" value="{{ $reopenMember?->id }}" data-status-id>

        <div class="modal-title" data-status-icon>
            <x-icon name="user-minus" class="i" data-icon-deactivate />
            <x-icon name="user-check" class="i" data-icon-activate hidden />
            <h2 id="staff-status-title"><span data-status-verb>{{ $reopenMember?->is_active === false ? 'Activate' : 'Deactivate' }}</span> <span data-status-name>{{ $reopenMember?->name }}</span>?</h2>
        </div>
        <p class="muted" data-status-text></p>

        <div class="field">
            <label for="status-password">Your password</label>
            <input id="status-password" type="password" name="password" required autocomplete="current-password">
            @error('password', 'toggleStaff') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
            <button type="submit" class="btn" data-status-submit></button>
        </div>
    </form>
</dialog>

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('staff-status-modal');
            const form = modal.querySelector('[data-status-form]');
            const password = modal.querySelector('#status-password');
            const texts = {
                deactivate: 'They will be logged out and can no longer log in. You can activate them again at any time.',
                activate: 'They will be able to log in again with their current password.',
            };

            const fill = ({ action, id, name, active }) => {
                const deactivate = active === '1';
                form.action = action;
                modal.querySelector('[data-status-id]').value = id;
                modal.querySelector('[data-status-name]').textContent = name;
                modal.querySelector('[data-status-verb]').textContent = deactivate ? 'Deactivate' : 'Activate';
                modal.querySelector('[data-status-text]').textContent = deactivate ? texts.deactivate : texts.activate;
                const submit = modal.querySelector('[data-status-submit]');
                submit.textContent = deactivate ? 'Deactivate' : 'Activate';
                submit.classList.toggle('btn-danger', deactivate);
                modal.querySelector('[data-status-icon]').classList.toggle('modal-title-accent', ! deactivate);
                modal.querySelector('[data-icon-deactivate]').toggleAttribute('hidden', ! deactivate);
                modal.querySelector('[data-icon-activate]').toggleAttribute('hidden', deactivate);
            };

            const open = (trigger) => {
                fill(trigger.dataset);
                modal.querySelector('.error')?.remove();
                password.value = '';
                trigger.closest('details')?.removeAttribute('open');
                modal.showModal();
                password.focus();
            };

            document.querySelectorAll('[data-status-toggle]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
            modal.querySelector('[data-modal-close]').addEventListener('click', () => modal.close());
            modal.addEventListener('click', (event) => event.target === modal && modal.close());
            document.addEventListener('keydown', (event) => event.key === 'Escape' && modal.open && modal.close());

            @if ($reopenMember)
                fill(@js(['action' => route('admin.staff.status', $reopenMember), 'id' => (string) $reopenMember->id, 'name' => $reopenMember->name, 'active' => $reopenMember->is_active ? '1' : '0']));
                modal.showModal();
                password.focus();
            @endif
        })();
    </script>
@endpush
