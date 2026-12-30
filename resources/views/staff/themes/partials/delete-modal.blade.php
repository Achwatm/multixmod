@php($reopen = $errors->deleteTheme->any() && old('delete_theme'))
<dialog class="modal" id="delete-theme-modal" aria-labelledby="delete-theme-title" @if ($reopen) data-open @endif>
    <form method="POST" action="{{ $reopen ? route('admin.themes.destroy', old('delete_theme')) : '' }}" data-delete-form>
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_theme" value="{{ $reopen ? old('delete_theme') : '' }}" data-delete-id>
        <input type="hidden" name="delete_theme_name" value="{{ $reopen ? old('delete_theme_name') : '' }}" data-delete-name-input>

        <div class="modal-title">
            <x-icon name="trash" class="i" />
            <h2 id="delete-theme-title">Delete <span data-delete-name>{{ $reopen ? old('delete_theme_name') : 'theme' }}</span>?</h2>
        </div>
        <p class="muted">This permanently deletes the theme. It cannot be undone. Confirm with your password.</p>

        <div class="field">
            <label for="delete-password">Password</label>
            <input id="delete-password" type="password" name="password" required autocomplete="current-password">
            @error('password', 'deleteTheme') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
            <button type="submit" class="btn btn-danger"><x-icon name="trash" class="i" /> Delete theme</button>
        </div>
    </form>
</dialog>

@push('scripts')
    <script>
        (() => {
            const modal = document.getElementById('delete-theme-modal');
            const form = modal.querySelector('[data-delete-form]');
            const password = modal.querySelector('#delete-password');

            const open = (trigger) => {
                form.action = trigger.dataset.action;
                modal.querySelector('[data-delete-id]').value = trigger.dataset.id;
                modal.querySelector('[data-delete-name-input]').value = trigger.dataset.name;
                modal.querySelector('[data-delete-name]').textContent = trigger.dataset.name;
                modal.querySelector('.error')?.remove();
                password.value = '';
                trigger.closest('details')?.removeAttribute('open');
                modal.showModal();
                password.focus();
            };

            document.querySelectorAll('[data-delete-theme]').forEach((trigger) => trigger.addEventListener('click', () => open(trigger)));
            modal.querySelector('[data-modal-close]').addEventListener('click', () => modal.close());
            modal.addEventListener('click', (event) => event.target === modal && modal.close());
            document.addEventListener('keydown', (event) => event.key === 'Escape' && modal.open && modal.close());

            if (modal.hasAttribute('data-open')) {
                modal.showModal();
                password.focus();
            }
        })();
    </script>
@endpush
