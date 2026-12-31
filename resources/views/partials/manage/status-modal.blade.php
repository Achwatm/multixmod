@php($reopenMember = $errors->{$statusBag}->any() && old('status_member') ? $statusModel::find(old('status_member')) : null)
@php($reopenMember = $reopenMember && auth()->user()->can('toggleStatus', $reopenMember) ? $reopenMember : null)
@php($statusTexts ??= ['deactivate' => 'They will be logged out and can no longer log in. You can activate them again at any time.', 'activate' => 'They will be able to log in again with their current password.'])
<dialog class="modal" id="status-modal" aria-labelledby="status-title" data-texts="{{ json_encode($statusTexts) }}"
    @if ($reopenMember) data-reopen="{{ json_encode(['action' => route($statusRoute, $reopenMember), 'id' => (string) $reopenMember->id, 'name' => $reopenMember->name, 'active' => $reopenMember->is_active ? '1' : '0']) }}" @endif>
    <form method="POST" action="{{ $reopenMember ? route($statusRoute, $reopenMember) : '' }}" data-status-form>
        @csrf
        @method('PATCH')
        <input type="hidden" name="status_member" value="{{ $reopenMember?->id }}" data-status-id>

        <div class="modal-title" data-status-icon>
            <x-icon name="user-minus" class="i" data-icon-deactivate />
            <x-icon name="user-check" class="i" data-icon-activate hidden />
            <h2 id="status-title"><span data-status-verb>{{ $reopenMember?->is_active === false ? 'Activate' : 'Deactivate' }}</span> <span data-status-name>{{ $reopenMember?->name }}</span>?</h2>
        </div>
        <p class="muted" data-status-text></p>

        <div class="field">
            <label for="status-password">Your password</label>
            <input id="status-password" type="password" name="password" required autocomplete="current-password">
            @error('password', $statusBag) <div class="error">{{ $message }}</div> @enderror
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
            <button type="submit" class="btn" data-status-submit></button>
        </div>
    </form>
</dialog>
