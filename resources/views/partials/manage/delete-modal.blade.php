{{-- Expects $deleteModel, $deleteRoute, $deleteBag, $deleteNoun and $deleteText (the default explanation). Triggers use data-delete-open. --}}
@php($reopen = $errors->{$deleteBag}->any() && old('delete_id') ? $deleteModel::find(old('delete_id')) : null)
@php($reopen = $reopen && auth()->user()->can('delete', $reopen) ? $reopen : null)
<dialog class="modal" id="delete-modal" aria-labelledby="delete-title" data-delete-modal data-text="{{ $deleteText }}"
    @if ($reopen) data-reopen="{{ json_encode(['action' => route($deleteRoute, $reopen), 'id' => (string) $reopen->getKey(), 'name' => $reopen->name, 'text' => old('delete_text')]) }}" @endif>
    <form method="POST" action="" data-delete-form>
        @csrf
        @method('DELETE')
        <input type="hidden" name="delete_id" data-delete-id>
        <input type="hidden" name="delete_text" data-delete-text-input>

        <div class="modal-title">
            <x-icon name="trash" class="i" />
            <h2 id="delete-title">Delete <span data-delete-name>{{ $deleteNoun }}</span>?</h2>
        </div>
        <p class="muted" data-delete-text></p>

        <div class="field">
            <label for="delete-password">Your password</label>
            <input id="delete-password" type="password" name="password" required autocomplete="current-password" data-delete-password>
            @error('password', $deleteBag) <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
            <button type="submit" class="btn btn-danger"><x-icon name="trash" class="i" /> Delete {{ $deleteNoun }}</button>
        </div>
    </form>
</dialog>
