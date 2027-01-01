<form method="POST" action="{{ $action }}" class="card form-card client-form">
    @csrf
    @isset($method)
        @method($method)
    @endisset

    <h2>Contact</h2>
    <div class="field-row">
        @include('tenant.clients.partials.field', ['name' => 'first_name', 'label' => 'First name', 'max' => 100, 'required' => true])
        @include('tenant.clients.partials.field', ['name' => 'last_name', 'label' => 'Last name', 'max' => 100, 'required' => true])
    </div>
    <div class="field-row">
        @include('tenant.clients.partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email'])
        @include('tenant.clients.partials.field', ['name' => 'phone', 'label' => 'Phone', 'type' => 'tel', 'max' => 30])
    </div>

    <div class="section">
        <h2>Company</h2>
        <div class="field-row">
            @include('tenant.clients.partials.field', ['name' => 'company_name', 'label' => 'Company name'])
            @include('tenant.clients.partials.field', ['name' => 'tax_number', 'label' => 'Tax number', 'max' => 30])
        </div>
    </div>

    <div class="section">
        <h2>Address</h2>
        <div class="field-row thirds">
            @include('tenant.clients.partials.field', ['name' => 'street', 'label' => 'Street'])
            @include('tenant.clients.partials.field', ['name' => 'building_number', 'label' => 'Building no.', 'max' => 20])
            @include('tenant.clients.partials.field', ['name' => 'apartment_number', 'label' => 'Apartment no.', 'max' => 20])
        </div>
        <div class="field-row city">
            @include('tenant.clients.partials.field', ['name' => 'postal_code', 'label' => 'Postal code', 'max' => 20])
            @include('tenant.clients.partials.field', ['name' => 'city', 'label' => 'City', 'max' => 100])
            @include('tenant.clients.partials.field', ['name' => 'country_code', 'label' => 'Country', 'max' => 2, 'hint' => 'Two letters, like PL'])
        </div>
    </div>

    @include('partials.manage.custom-fields-form', ['owner' => $client, 'relation' => 'fields'])

    <div class="form-actions" style="margin-top: 8px">
        <button type="submit" class="btn">{{ $submit }}</button>
        <a href="{{ $cancel }}" class="btn btn-secondary">Cancel</a>
    </div>
</form>
