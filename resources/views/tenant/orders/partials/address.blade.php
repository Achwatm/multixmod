@if ($address)
    <address class="order-address">
        <strong>{{ $address['name'] ?? '' }}</strong>
        @isset($address['company'])<span>{{ $address['company'] }}</span>@endisset
        <span>{{ trim(($address['street'] ?? '').' '.($address['building_number'] ?? '').(isset($address['apartment_number']) ? '/'.$address['apartment_number'] : '')) }}</span>
        <span>{{ trim(($address['postal_code'] ?? '').' '.($address['city'] ?? '')) }}</span>
        @isset($address['country_code'])<span>{{ \Locale::getDisplayRegion('-'.$address['country_code'], 'en') }}</span>@endisset
        @isset($address['tax_number'])<span class="muted">Tax number {{ $address['tax_number'] }}</span>@endisset
        @isset($address['phone'])<span class="muted">{{ $address['phone'] }}</span>@endisset
    </address>
@else
    <p class="muted" style="margin: 0">Not given.</p>
@endif
