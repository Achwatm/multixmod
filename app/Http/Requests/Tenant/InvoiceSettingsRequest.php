<?php

namespace App\Http\Requests\Tenant;

use App\Models\Invoice;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Locale;

class InvoiceSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manageSettings', Invoice::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:255'],
            'tax_number' => ['nullable', 'string', 'max:30'],
            'street' => ['required', 'string', 'max:255'],
            'building_number' => ['nullable', 'string', 'max:20'],
            'apartment_number' => ['nullable', 'string', 'max:20'],
            'postal_code' => ['required', 'string', 'max:20'],
            'city' => ['required', 'string', 'max:100'],
            'country_code' => ['required', 'string', 'size:2', function (string $attribute, mixed $value, Closure $fail) {
                if (in_array(Locale::getDisplayRegion('-'.mb_strtoupper((string) $value), 'en'), [mb_strtoupper((string) $value), 'Unknown Region'], true)) {
                    $fail('Enter a valid two-letter country code, like GB or PL.');
                }
            }],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'bank_name' => ['nullable', 'string', 'max:255'],
            'bank_account' => ['nullable', 'string', 'max:50'],
            'number_prefix' => ['required', 'string', 'max:10', 'regex:/^[A-Za-z0-9]+$/'],
            'payment_days' => ['required', 'integer', 'min:0', 'max:365'],
            'footer_note' => ['nullable', 'string', 'max:2000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['number_prefix.regex' => 'Use only letters and numbers, like INV.'];
    }

    /**
     * @return array<string, mixed>
     */
    public function settings(): array
    {
        return collect($this->validated())
            ->map(fn ($value, $key) => is_string($value) ? (trim($value) === '' ? null : trim($value)) : $value)
            ->merge(['country_code' => mb_strtoupper(trim($this->validated('country_code'))), 'number_prefix' => mb_strtoupper(trim($this->validated('number_prefix')))])
            ->all();
    }
}
