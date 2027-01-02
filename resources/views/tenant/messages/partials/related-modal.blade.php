@if ($relatedTypes)
    <dialog class="modal modal-wide related-modal" id="related-modal" aria-labelledby="related-modal-title" data-search-url="{{ route('tenant.messages.related') }}">
        <div class="modal-title modal-title-accent">
            <x-icon name="clipboard" class="i" />
            <h2 id="related-modal-title">Link {{ count($relatedTypes) > 1 ? 'an order or ticket' : ['order' => 'an order', 'ticket' => 'a ticket'][array_key_first($relatedTypes)] }}</h2>
        </div>
        <p class="muted">The message shows a link to it. Only people who can open it can follow the link.</p>

        @if (count($relatedTypes) > 1)
            <div class="related-types" role="tablist" aria-label="What to link">
                @foreach ($relatedTypes as $type => $typeLabel)
                    <button type="button" role="tab" aria-selected="{{ $loop->first ? 'true' : 'false' }}" data-related-type="{{ $type }}"><x-icon :name="$type === 'order' ? 'clipboard' : 'ticket'" class="i" /> {{ $typeLabel }}</button>
                @endforeach
            </div>
        @endif

        <label class="staff-search">
            <x-icon name="search" class="i" />
            <input type="search" autocomplete="off" spellcheck="false" aria-label="Search" data-related-search data-type="{{ array_key_first($relatedTypes) }}"
                data-placeholder-order="Search by order number or customer" data-placeholder-ticket="Search by ticket number or subject">
        </label>

        <div class="related-results" aria-live="polite">
            <p class="staff-state" data-state="loading"><span class="spinner" aria-hidden="true"></span> Loading…</p>
            <p class="staff-state" data-state="empty" hidden>Nothing matches your search.</p>
            <p class="staff-state" data-state="error" hidden>Loading failed. Please try again.</p>
            <ul class="related-list" data-state="results" data-related-rows hidden></ul>
        </div>

        <template data-related-row>
            <li>
                <button type="button" class="related-result" data-related-pick>
                    <span class="related-result-mark" data-field="icon"></span>
                    <span class="related-result-text"><strong data-field="title"></strong><small data-field="text"></small></span>
                    <span class="related-result-meta"><span class="badge" data-field="status"></span><small data-field="date"></small></span>
                </button>
            </li>
        </template>
        <template data-related-icon-order><x-icon name="clipboard" class="i" /></template>
        <template data-related-icon-ticket><x-icon name="ticket" class="i" /></template>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
        </div>
    </dialog>
@endif
