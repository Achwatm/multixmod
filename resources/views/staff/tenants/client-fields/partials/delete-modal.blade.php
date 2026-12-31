@php($reopen = $errors->deleteClientField->any() && old('delete_field') ? $fields->firstWhere('id', (int) old('delete_field')) : null)
<dialog class="modal" id="delete-field-modal" aria-labelledby="delete-field-title" @if ($reopen) data-open @endif>
    <form method="POST" action="{{ $reopen ? route('admin.tenants.client-fields.destroy', [$tenant, $reopen->id]) : '' }}" data-delete-form>
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_field" value="{{ $reopen?->id }}" data-delete-id>

        <div class="modal-title">
            <x-icon name="trash" class="i" />
            <h2 id="delete-field-title">Delete <span data-delete-name>{{ $reopen?->display_name ?? 'field' }}</span>?</h2>
        </div>
        <p class="muted" data-delete-text></p>

        <div class="field">
            <label for="delete-password">Your password</label>
            <input id="delete-password" type="password" name="password" required autocomplete="current-password">
            @error('password', 'deleteClientField') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
            <button type="submit" class="btn btn-danger"><x-icon name="trash" class="i" /> Delete field</button>
        </div>
    </form>
</dialog>

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('delete-field-modal');
            const form = modal.querySelector('[data-delete-form]');
            const password = modal.querySelector('#delete-password');

            const fill = ({ action, id, name, count }) => {
                form.action = action;
                modal.querySelector('[data-delete-id]').value = id;
                modal.querySelector('[data-delete-name]').textContent = name;
                modal.querySelector('[data-delete-text]').textContent = count === '0'
                    ? 'No client has a value for this field yet. Confirm with your password.'
                    : `This also deletes the values stored for ${count} ${count === '1' ? 'client' : 'clients'}. It cannot be undone. Confirm with your password.`;
            };

            const open = (trigger) => {
                fill(trigger.dataset);
                modal.querySelector('.error')?.remove();
                password.value = '';
                trigger.closest('details')?.removeAttribute('open');
                modal.showModal();
                password.focus();
            };

            document.querySelectorAll('[data-delete-field]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
            modal.querySelector('[data-modal-close]').addEventListener('click', () => modal.close());
            modal.addEventListener('click', (event) => event.target === modal && modal.close());
            document.addEventListener('keydown', (event) => event.key === 'Escape' && modal.open && modal.close());

            @if ($reopen)
                fill(@js(['action' => route('admin.tenants.client-fields.destroy', [$tenant, $reopen->id]), 'id' => (string) $reopen->id, 'name' => $reopen->display_name, 'count' => (string) $reopen->clients_count]));
                modal.showModal();
                password.focus();
            @endif
        })();
    </script>
@endpush
