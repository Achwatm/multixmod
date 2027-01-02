{{-- Expects $key (billing or shipping) and $address (the saved parts); $required marks the needed fields. --}}
@php($req = $required ?? false)
@php($fieldValue = fn (string $part) => old("{$key}.{$part}", $address[$part] ?? null))
<div class="field-row">
    <div class="field">
        <label for="{{ $key }}-name">Full name</label>
        <input id="{{ $key }}-name" type="text" name="{{ $key }}[name]" value="{{ $fieldValue('name') }}" maxlength="150" autocomplete="{{ $key }} name" @required($req)>
        @error("{$key}.name") <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="{{ $key }}-company">Company <span class="optional">optional</span></label>
        <input id="{{ $key }}-company" type="text" name="{{ $key }}[company]" value="{{ $fieldValue('company') }}" maxlength="255" autocomplete="{{ $key }} organization">
        @error("{$key}.company") <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
<div class="field-row address-street">
    <div class="field">
        <label for="{{ $key }}-street">Street</label>
        <input id="{{ $key }}-street" type="text" name="{{ $key }}[street]" value="{{ $fieldValue('street') }}" maxlength="255" autocomplete="{{ $key }} address-line1" @required($req)>
        @error("{$key}.street") <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="{{ $key }}-building">Building no.</label>
        <input id="{{ $key }}-building" type="text" name="{{ $key }}[building_number]" value="{{ $fieldValue('building_number') }}" maxlength="20">
        @error("{$key}.building_number") <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="{{ $key }}-apartment">Apartment no.</label>
        <input id="{{ $key }}-apartment" type="text" name="{{ $key }}[apartment_number]" value="{{ $fieldValue('apartment_number') }}" maxlength="20">
        @error("{$key}.apartment_number") <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
<div class="field-row address-city">
    <div class="field">
        <label for="{{ $key }}-postal">Postal code</label>
        <input id="{{ $key }}-postal" type="text" name="{{ $key }}[postal_code]" value="{{ $fieldValue('postal_code') }}" maxlength="20" autocomplete="{{ $key }} postal-code" @required($req)>
        @error("{$key}.postal_code") <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="{{ $key }}-city">City</label>
        <input id="{{ $key }}-city" type="text" name="{{ $key }}[city]" value="{{ $fieldValue('city') }}" maxlength="100" autocomplete="{{ $key }} address-level2" @required($req)>
        @error("{$key}.city") <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="{{ $key }}-country">Country</label>
        <input id="{{ $key }}-country" type="text" name="{{ $key }}[country_code]" value="{{ $fieldValue('country_code') }}" maxlength="2" autocomplete="{{ $key }} country" placeholder="GB" @required($req)>
        @error("{$key}.country_code") <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
<div class="field-row">
    <div class="field">
        <label for="{{ $key }}-tax">Tax number <span class="optional">optional</span></label>
        <input id="{{ $key }}-tax" type="text" name="{{ $key }}[tax_number]" value="{{ $fieldValue('tax_number') }}" maxlength="30">
        @error("{$key}.tax_number") <div class="error">{{ $message }}</div> @enderror
    </div>
    <div class="field">
        <label for="{{ $key }}-phone">Phone <span class="optional">optional</span></label>
        <input id="{{ $key }}-phone" type="tel" name="{{ $key }}[phone]" value="{{ $fieldValue('phone') }}" maxlength="30" autocomplete="{{ $key }} tel">
        @error("{$key}.phone") <div class="error">{{ $message }}</div> @enderror
    </div>
</div>
