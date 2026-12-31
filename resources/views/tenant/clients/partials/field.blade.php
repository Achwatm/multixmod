<div class="field">
    <label for="{{ $name }}">{{ $label }}</label>
    <input id="{{ $name }}" type="{{ $type ?? 'text' }}" name="{{ $name }}" value="{{ old($name, $client->{$name}) }}" maxlength="{{ $max ?? 255 }}" @if ($required ?? false) required @endif autocomplete="off">
    @isset($hint) <div class="field-hint">{{ $hint }}</div> @endisset
    @error($name) <div class="error">{{ $message }}</div> @enderror
</div>
