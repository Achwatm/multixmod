@if ($customFields->isNotEmpty())
    @php($fieldValues = $owner->exists ? $owner->{$relation}->pluck('pivot.value', 'id') : collect())
    <div class="section">
        <h2>Additional fields</h2>
        <div class="extra-fields">
            @foreach ($customFields as $customField)
                @php($fieldId = "field-{$customField->machine_name}")
                @php($fieldName = "fields[{$customField->machine_name}]")
                @php($fieldValue = old("fields.{$customField->machine_name}", $fieldValues[$customField->id] ?? null))
                <div @class(['field', 'wide' => $customField->type === \App\Enums\FieldType::Text])>
                    @switch($customField->type)
                        @case(\App\Enums\FieldType::Boolean)
                            <input type="hidden" name="{{ $fieldName }}" value="0">
                            <label class="checkbox extra-checkbox" for="{{ $fieldId }}">
                                <input id="{{ $fieldId }}" type="checkbox" name="{{ $fieldName }}" value="1" @checked((bool) $fieldValue)>
                                {{ $customField->display_name }}
                            </label>
                            @break
                        @case(\App\Enums\FieldType::Text)
                            <label for="{{ $fieldId }}">{{ $customField->display_name }}</label>
                            <textarea id="{{ $fieldId }}" name="{{ $fieldName }}" rows="4" maxlength="65000">{{ $fieldValue }}</textarea>
                            @break
                        @case(\App\Enums\FieldType::Integer)
                            <label for="{{ $fieldId }}">{{ $customField->display_name }}</label>
                            <input id="{{ $fieldId }}" type="number" name="{{ $fieldName }}" value="{{ $fieldValue }}" step="1">
                            @break
                        @case(\App\Enums\FieldType::Decimal)
                            <label for="{{ $fieldId }}">{{ $customField->display_name }}</label>
                            <input id="{{ $fieldId }}" type="number" name="{{ $fieldName }}" value="{{ $fieldValue }}" step="any">
                            @break
                        @case(\App\Enums\FieldType::Date)
                            <label for="{{ $fieldId }}">{{ $customField->display_name }}</label>
                            <input id="{{ $fieldId }}" type="date" name="{{ $fieldName }}" value="{{ $fieldValue }}">
                            @break
                        @default
                            <label for="{{ $fieldId }}">{{ $customField->display_name }}</label>
                            <input id="{{ $fieldId }}" type="text" name="{{ $fieldName }}" value="{{ $fieldValue }}" maxlength="255" autocomplete="off">
                    @endswitch
                    @error("fields.{$customField->machine_name}") <div class="error">{{ $message }}</div> @enderror
                </div>
            @endforeach
        </div>
    </div>
@endif
