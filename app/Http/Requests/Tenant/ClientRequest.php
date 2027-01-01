<?php

namespace App\Http\Requests\Tenant;

use App\Enums\CustomFieldSet;
use App\Http\Requests\Concerns\ValidatesCustomFields;
use App\Models\Client;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Locale;

class ClientRequest extends FormRequest
{
    use ValidatesCustomFields;

    public function authorize(): bool
    {
        $client = $this->route('client');

        return (bool) ($client ? $this->user()?->can('update', $client) : $this->user()?->can('create', Client::class));
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('country_code')) {
            $this->merge(['country_code' => mb_strtoupper(trim($this->input('country_code')))]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'string', 'email', 'max:255', Rule::unique(Client::class)->ignore($this->route('client'))],
            'phone' => ['nullable', 'string', 'max:30'],
            'tax_number' => ['nullable', 'string', 'max:30'],
            'street' => ['nullable', 'string', 'max:255'],
            'building_number' => ['nullable', 'string', 'max:20'],
            'apartment_number' => ['nullable', 'string', 'max:20'],
            'postal_code' => ['nullable', 'string', 'max:20'],
            'city' => ['nullable', 'string', 'max:100'],
            'country_code' => ['nullable', 'string', 'size:2', function (string $attribute, mixed $value, Closure $fail) {
                if (in_array(Locale::getDisplayRegion("-{$value}", 'en'), [$value, 'Unknown Region'], true)) {
                    $fail('Enter a valid two-letter country code, like PL or DE.');
                }
            }],
            ...$this->customFieldRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return $this->customFieldMessages();
    }

    protected function customFieldSet(): CustomFieldSet
    {
        return CustomFieldSet::Clients;
    }
}
