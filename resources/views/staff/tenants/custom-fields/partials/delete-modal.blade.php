@php($reopen = $errors->deleteCustomField->any() && old('delete_field') ? $fields->firstWhere('id', (int) old('delete_field')) : null)
<dialog class="modal" id="delete-field-modal" aria-labelledby="delete-field-title" data-owner="{{ $set->owner() }}" data-noun="{{ $set->noun() }}"
    @if ($reopen) data-reopen="{{ json_encode(['action' => route('admin.tenants.fields.destroy', [$tenant, $set, $reopen->id]), 'id' => (string) $reopen->id, 'name' => $reopen->display_name, 'count' => (string) $reopen->values_count]) }}" @endif>
    <form method="POST" action="{{ $reopen ? route('admin.tenants.fields.destroy', [$tenant, $set, $reopen->id]) : '' }}" data-delete-form>
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_field" value="{{ $reopen?->id }}" data-delete-id>

        <div class="modal-title">
            <x-icon name="trash" class="i" />
            <h2 id="delete-field-title">Delete <span data-delete-name>{{ $reopen?->display_name ?? $set->noun() }}</span>?</h2>
        </div>
        <p class="muted" data-delete-text></p>

        <div class="field">
            <label for="delete-password">Your password</label>
            <input id="delete-password" type="password" name="password" required autocomplete="current-password">
            @error('password', 'deleteCustomField') <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
            <button type="submit" class="btn btn-danger"><x-icon name="trash" class="i" /> Delete {{ $set->noun() }}</button>
        </div>
    </form>
</dialog>
