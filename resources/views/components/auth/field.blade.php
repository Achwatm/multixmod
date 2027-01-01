{{-- A labelled auth input with an icon. Password inputs get a show/hide button (shown by auth.js), and optionally a strength meter or a match check. --}}
@props(['name', 'label', 'type' => 'text', 'icon' => null, 'value' => null, 'hint' => null, 'strength' => false, 'matches' => null])
<div class="field auth-field">
    <label for="{{ $name }}">{{ $label }}</label>
    <div @class(['input-wrap', 'has-icon' => $icon, 'has-toggle' => $type === 'password'])>
        @if ($icon)
            <x-icon :name="$icon" class="input-icon" />
        @endif
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" @if (! is_null($value)) value="{{ $value }}" @endif {{ $attributes }}>
        @if ($type === 'password')
            <button type="button" class="input-toggle" data-password-toggle aria-controls="{{ $name }}" aria-label="Show password" aria-pressed="false" hidden>
                <x-icon name="eye" class="toggle-show" />
                <x-icon name="eye-off" class="toggle-hide" />
            </button>
        @endif
    </div>
    @if ($strength)
        <div class="strength" data-strength="{{ $name }}" hidden>
            <span class="strength-bars" aria-hidden="true"><i></i><i></i><i></i><i></i></span>
            <small data-strength-label aria-live="polite">At least 8 characters</small>
        </div>
    @elseif ($matches)
        <div class="match" data-matches="{{ $matches }}" data-input="{{ $name }}" aria-live="polite" hidden></div>
    @elseif ($hint)
        <div class="field-hint">{{ $hint }}</div>
    @endif
    @error($name) <div class="error">{{ $message }}</div> @enderror
</div>
