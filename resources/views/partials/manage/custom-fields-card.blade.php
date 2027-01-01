@if ($customFields->isNotEmpty())
    @php($fieldValues = $owner->{$relation}->pluck('pivot.value', 'id'))
    <div class="card wide">
        <h2>{{ $title ?? 'Additional fields' }}</h2>
        <dl class="facts">
            @foreach ($customFields as $customField)
                <dt>{{ $customField->display_name }}</dt>
                <dd @class(['extra-text' => $customField->type === \App\Enums\FieldType::Text])>{{ $customField->type->display($fieldValues[$customField->id] ?? null) }}</dd>
            @endforeach
        </dl>
    </div>
@endif
