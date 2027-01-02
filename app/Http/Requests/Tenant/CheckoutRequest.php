<?php

namespace App\Http\Requests\Tenant;

use App\Enums\CustomFieldSet;
use App\Enums\PaymentMethod;
use App\Http\Requests\Concerns\ValidatesAddresses;
use App\Http\Requests\Concerns\ValidatesCustomFields;
use App\Models\Client;
use App\Models\Order;
use App\Models\Tenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    use ValidatesAddresses, ValidatesCustomFields;

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('buy', Order::class);
    }

    /**
     * An admin or employee ordering for a client may leave the billing address empty to use the client's.
     */
    protected function prepareForValidation(): void
    {
        $client = $this->choosesClient() && $this->filled('client_id') ? Client::find($this->input('client_id')) : null;

        if ($client && ! array_filter((array) $this->input('billing', []))) {
            $this->merge(['billing' => [
                'name' => $client->name,
                'company' => $client->company_name,
                'tax_number' => $client->tax_number,
                'street' => $client->street,
                'building_number' => $client->building_number,
                'apartment_number' => $client->apartment_number,
                'postal_code' => $client->postal_code,
                'city' => $client->city,
                'country_code' => $client->country_code,
                'phone' => $client->phone,
            ]]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'client_id' => $this->choosesClient() ? ['nullable', 'integer', Rule::exists(Client::class, 'id')->where('is_active', true)] : ['prohibited'],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'customer_notes' => ['nullable', 'string', 'max:5000'],
            'same_as_billing' => ['boolean'],
            ...$this->addressRules('billing', required: true),
            ...$this->addressRules('shipping', required: ! $this->boolean('same_as_billing')),
            ...$this->customFieldRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->addressAttributes('billing'),
            ...$this->addressAttributes('shipping'),
            ...$this->customFields()->mapWithKeys(fn ($field) => ["fields.{$field->machine_name}" => $field->display_name])->all(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...$this->customFieldMessages(),
            'billing.street.required' => 'Enter the billing street, or choose a client to use their address.',
        ];
    }

    public function choosesClient(): bool
    {
        return (bool) $this->user()?->can('chooseClient', Order::class) && (bool) Tenant::current()?->hasModule(Client::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function orderAttributes(): array
    {
        $billing = $this->address('billing');

        return [
            'client_id' => $this->choosesClient() ? $this->validated('client_id') : null,
            'payment_method' => $this->validated('payment_method'),
            'customer_notes' => $this->validated('customer_notes'),
            'billing_address' => $billing,
            'shipping_address' => $this->boolean('same_as_billing') ? $billing : $this->address('shipping'),
        ];
    }

    protected function customFieldSet(): CustomFieldSet
    {
        return CustomFieldSet::Orders;
    }
}
