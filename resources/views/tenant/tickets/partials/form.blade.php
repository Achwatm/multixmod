@php($isAgent = auth()->user()->hasRole(\App\Enums\TenantRole::Admin, \App\Enums\TenantRole::Employee))
<form method="POST" action="{{ $action }}" class="card form-card ticket-form">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <h2>Problem</h2>
    <div class="field">
        <label for="subject">Subject</label>
        <input id="subject" type="text" name="subject" value="{{ old('subject', $ticket->subject) }}" required maxlength="255" autocomplete="off" placeholder="Short summary, like: Invoice PDF does not open">
        @error('subject') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="7" required maxlength="65000" placeholder="What happened, what you expected and the steps to reproduce it.">{{ old('description', $ticket->description) }}</textarea>
        @error('description') <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field-row">
        <div class="field">
            <label for="category_id">Category</label>
            <select id="category_id" name="category_id">
                <option value="">No category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $ticket->category_id) === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @if ($isAgent)
                <div class="field-hint"><a href="{{ route('tenant.tickets.categories.index') }}">Manage categories</a></div>
            @endif
            @error('category_id') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="priority">Priority</label>
            <select id="priority" name="priority" required>
                @foreach (\App\Enums\TicketPriority::cases() as $priority)
                    <option value="{{ $priority->value }}" @selected(old('priority', $ticket->priority?->value) === $priority->value)>{{ $priority->label() }}</option>
                @endforeach
            </select>
            @error('priority') <div class="error">{{ $message }}</div> @enderror
        </div>
    </div>

    @if ($ticketFields->isNotEmpty())
        @php($fieldValues = $ticket->relationLoaded('ticketFields') ? $ticket->ticketFields->pluck('pivot.value', 'id') : collect())
        <div class="section">
            <h2>Additional fields</h2>
            <div class="extra-fields">
                @foreach ($ticketFields as $ticketField)
                    @php($fieldId = "field-{$ticketField->machine_name}")
                    @php($fieldName = "fields[{$ticketField->machine_name}]")
                    @php($fieldValue = old("fields.{$ticketField->machine_name}", $fieldValues[$ticketField->id] ?? null))
                    <div @class(['field', 'wide' => $ticketField->type === \App\Enums\FieldType::Text])>
                        @switch($ticketField->type)
                            @case(\App\Enums\FieldType::Boolean)
                                <input type="hidden" name="{{ $fieldName }}" value="0">
                                <label class="checkbox extra-checkbox" for="{{ $fieldId }}">
                                    <input id="{{ $fieldId }}" type="checkbox" name="{{ $fieldName }}" value="1" @checked((bool) $fieldValue)>
                                    {{ $ticketField->display_name }}
                                </label>
                                @break
                            @case(\App\Enums\FieldType::Text)
                                <label for="{{ $fieldId }}">{{ $ticketField->display_name }}</label>
                                <textarea id="{{ $fieldId }}" name="{{ $fieldName }}" rows="4" maxlength="65000">{{ $fieldValue }}</textarea>
                                @break
                            @case(\App\Enums\FieldType::Integer)
                                <label for="{{ $fieldId }}">{{ $ticketField->display_name }}</label>
                                <input id="{{ $fieldId }}" type="number" name="{{ $fieldName }}" value="{{ $fieldValue }}" step="1">
                                @break
                            @case(\App\Enums\FieldType::Decimal)
                                <label for="{{ $fieldId }}">{{ $ticketField->display_name }}</label>
                                <input id="{{ $fieldId }}" type="number" name="{{ $fieldName }}" value="{{ $fieldValue }}" step="any">
                                @break
                            @case(\App\Enums\FieldType::Date)
                                <label for="{{ $fieldId }}">{{ $ticketField->display_name }}</label>
                                <input id="{{ $fieldId }}" type="date" name="{{ $fieldName }}" value="{{ $fieldValue }}">
                                @break
                            @default
                                <label for="{{ $fieldId }}">{{ $ticketField->display_name }}</label>
                                <input id="{{ $fieldId }}" type="text" name="{{ $fieldName }}" value="{{ $fieldValue }}" maxlength="255" autocomplete="off">
                        @endswitch
                        @error("fields.{$ticketField->machine_name}") <div class="error">{{ $message }}</div> @enderror
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    @if ($isAgent)
        <div class="section">
            <h2>Handling</h2>
            <div class="field-row">
                <div class="field">
                    <label for="requester_id">Requester</label>
                    <select id="requester_id" name="requester_id" required>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('requester_id', $ticket->requester_id) === (string) $user->id)>{{ $user->name }} ({{ ucfirst($user->role->value) }})</option>
                        @endforeach
                    </select>
                    @error('requester_id') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="assigned_to">Assigned to</label>
                    <select id="assigned_to" name="assigned_to">
                        <option value="">Unassigned</option>
                        @foreach ($agents as $agent)
                            <option value="{{ $agent->id }}" @selected((string) old('assigned_to', $ticket->assigned_to) === (string) $agent->id)>{{ $agent->name }}</option>
                        @endforeach
                    </select>
                    @error('assigned_to') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>
            <div class="field-row three">
                <div class="field">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        @foreach (\App\Enums\TicketStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected(old('status', $ticket->status?->value) === $status->value)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    @error('status') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="source">Source</label>
                    <select id="source" name="source" required>
                        @foreach (\App\Enums\TicketSource::cases() as $source)
                            <option value="{{ $source->value }}" @selected(old('source', $ticket->source?->value) === $source->value)>{{ $source->label() }}</option>
                        @endforeach
                    </select>
                    @error('source') <div class="error">{{ $message }}</div> @enderror
                </div>
                <div class="field">
                    <label for="due_at">Due</label>
                    <input id="due_at" type="datetime-local" name="due_at" value="{{ old('due_at', $ticket->due_at?->format('Y-m-d\TH:i')) }}">
                    <div class="field-hint">{{ $ticket->exists ? 'The SLA deadline.' : 'Leave empty to set it from the priority.' }}</div>
                    @error('due_at') <div class="error">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>
    @endif

    <div class="form-actions" style="margin-top: 8px">
        <button type="submit" class="btn">{{ $submit }}</button>
        <a href="{{ $cancel }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
