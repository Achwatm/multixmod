@if ($relatedOptions)
    <label class="chat-about">
        <x-icon name="clipboard" class="i" />
        <span class="visually-hidden">About</span>
        <select name="related" aria-label="About an order or ticket">
            <option value="">Not about an order or ticket</option>
            @foreach ($relatedOptions as $group => $options)
                <optgroup label="{{ $group }}">
                    @foreach ($options as $optionKey => $optionLabel)
                        <option value="{{ $optionKey }}" @selected(old('related', $related ?? null) === $optionKey)>{{ Str::limit($optionLabel, 60) }}</option>
                    @endforeach
                </optgroup>
            @endforeach
        </select>
    </label>
@endif
