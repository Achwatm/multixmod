<form method="POST" action="{{ $action }}" data-theme-form novalidate>
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <div class="edit-grid">
        <div>
            <div class="field name-field">
                <label for="name">Name</label>
                <input id="name" type="text" name="name" value="{{ old('name', $theme->name) }}" required maxlength="255">
                @error('name') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="colors">
                @foreach (['light', 'dark'] as $mode)
                    <div class="color-group">
                        <h3>{{ ucfirst($mode) }} mode</h3>
                        @foreach (\App\Models\Theme::LABELS as $color => $label)
                            @php($field = "{$mode}_{$color}")
                            @php($default = \App\Models\Theme::DEFAULTS[$mode][$color])
                            @php($value = old($field, $theme->{$field}))
                            <div class="color-field" data-color-field="{{ $field }}" data-mode="{{ $mode }}" data-color="{{ $color }}" data-default="{{ $default }}">
                                <label for="{{ $field }}">{{ $label }}</label>
                                <div class="color-input">
                                    <input type="color" value="{{ preg_match(\App\Casts\HexColor::PATTERN, (string) $value) ? strtolower($value) : $default }}" aria-label="{{ ucfirst($mode) }} {{ strtolower($label) }} picker" data-color-picker>
                                    <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ $value }}" placeholder="{{ $default }}" maxlength="7" autocomplete="off" spellcheck="false" data-color-text>
                                    <button type="button" class="color-reset" title="Use default ({{ $default }})" aria-label="Use default {{ strtolower($label) }}" data-color-reset><x-icon name="reset" class="i" /></button>
                                </div>
                                @error($field) <div class="error">{{ $message }}</div> @enderror
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <div class="form-actions">
                <button type="submit" class="btn">{{ $submit }}</button>
                <a href="{{ $cancel }}" class="btn btn-secondary">Cancel</a>
            </div>
        </div>

        <aside class="edit-aside">
            <div class="card live-card">
                <div class="live-head">
                    <h2>Live preview</h2>
                </div>
                <p class="muted" style="margin: -6px 0 14px; font-size: 13px">Default layout{{ $layout ? ": {$layout->name}" : '' }}</p>
                <div class="mocks">
                    @include('staff.themes.partials.mock', ['mode' => 'light'])
                    @include('staff.themes.partials.mock', ['mode' => 'dark'])
                </div>
            </div>
        </aside>
    </div>
</form>
