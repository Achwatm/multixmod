{{-- A dialog that loads results from $url as you type. Expects $id, $icon, $title, $text, $placeholder and $url. --}}
<dialog class="modal modal-wide inv-search" id="{{ $id }}" aria-labelledby="{{ $id }}-title" data-search-url="{{ $url }}">
    <div class="modal-title modal-title-accent">
        <x-icon :name="$icon" class="i" />
        <h2 id="{{ $id }}-title">{{ $title }}</h2>
    </div>
    <p class="muted">{{ $text }}</p>

    <label class="staff-search">
        <x-icon name="search" class="i" />
        <input type="search" placeholder="{{ $placeholder }}" autocomplete="off" spellcheck="false" aria-label="Search" data-search-input>
    </label>

    <div class="inv-search-results" aria-live="polite">
        <p class="staff-state" data-state="loading"><span class="spinner" aria-hidden="true"></span> Loading…</p>
        <p class="staff-state" data-state="empty" hidden>Nothing matches your search.</p>
        <p class="staff-state" data-state="error" hidden>Loading failed. Please try again.</p>
        <ul class="inv-search-list" data-state="results" data-search-rows hidden></ul>
    </div>

    <template data-search-row>
        <li>
            <button type="button" class="inv-search-result" data-search-pick>
                <span class="inv-search-mark"><x-icon :name="$icon" class="i" /></span>
                <span class="inv-search-text"><strong data-field="title"></strong><small data-field="text"></small></span>
                <small class="inv-search-meta" data-field="meta"></small>
            </button>
        </li>
    </template>

    <div class="modal-actions">
        <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
    </div>
</dialog>
