<form method="POST" action="{{ $action }}" class="card form-card">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="field">
        <label for="display_name">Display name</label>
        <input id="display_name" type="text" name="display_name" value="{{ old('display_name', $field->display_name) }}" required maxlength="255" autocomplete="off" placeholder="{{ $set->example()[0] }}" data-display-name>
        <div class="field-hint">The label tenant users see, for example {{ $set->example()[0] }}.</div>
        @error('display_name') <div class="error">{{ $message }}</div> @enderror
    </div>

    @if ($field->exists)
        <div class="field">
            <label>Machine name</label>
            <div class="readonly-value"><code class="db">{{ $field->machine_name }}</code></div>
        </div>
        <div class="field">
            <label>Type</label>
            <div class="readonly-value"><span class="badge">{{ $field->type->label() }}</span> <code class="db">{{ $field->type->value }}</code></div>
            <div class="field-hint">The machine name and type can't be changed, because stored values depend on them.</div>
        </div>
    @else
        <div class="field">
            <label for="machine_name">Machine name</label>
            <input id="machine_name" type="text" name="machine_name" value="{{ old('machine_name') }}" required maxlength="64" autocomplete="off" spellcheck="false" placeholder="{{ $set->example()[1] }}" data-machine-name>
            <div class="field-hint">A unique key in lowercase with underscores. It can't be changed later.</div>
            @error('machine_name') <div class="error">{{ $message }}</div> @enderror
        </div>
        <div class="field">
            <label for="type">Type</label>
            <select id="type" name="type" required>
                @foreach ($types as $type)
                    <option value="{{ $type->value }}" @selected(old('type', 'varchar') === $type->value)>{{ $type->label() }} ({{ $type->value }})</option>
                @endforeach
            </select>
            @error('type') <div class="error">{{ $message }}</div> @enderror
        </div>
    @endif

    <div class="form-actions" style="margin-top: 8px">
        <button type="submit" class="btn">{{ $submit }}</button>
        <a href="{{ route('admin.tenants.fields.index', [$tenant, $set]) }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
