@if ($relatedTypes)
    @php($linked = \App\Models\Message::findRelated(old('related', $related ?? null)))
    @php($linked = $linked && auth()->user()->can('view', $linked) ? $linked : null)
    @php($linkedType = $linked?->getMorphClass())
    <div class="related-picker" data-related-picker>
        <input type="hidden" name="related" value="{{ $linked ? $linkedType.':'.$linked->getKey() : '' }}" data-related-input>
        <span class="chat-related related-chosen" data-related-chosen @unless ($linked) hidden @endunless>
            <x-icon name="clipboard" class="i" data-related-icon="order" :hidden="$linkedType !== 'order'" />
            <x-icon name="ticket" class="i" data-related-icon="ticket" :hidden="$linkedType !== 'ticket'" />
            <span data-related-label>{{ $linked ? Str::limit(\App\Models\Message::labelFor($linked), 48) : '' }}</span>
            <button type="button" class="related-clear" title="Remove link" aria-label="Remove link" data-related-clear><x-icon name="x" class="i" /></button>
        </span>
        <button type="button" class="related-open" data-related-open @if ($linked) hidden @endif>
            <x-icon name="clipboard" class="i" /> Link {{ collect($relatedTypes)->keys()->map(fn ($type) => ['order' => 'an order', 'ticket' => 'a ticket'][$type])->join(' or ') }}
        </button>
    </div>
@endif
