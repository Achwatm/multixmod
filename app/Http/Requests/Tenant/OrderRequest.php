<?php

namespace App\Http\Requests\Tenant;

use App\Enums\CustomFieldSet;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Http\Requests\Concerns\ValidatesAddresses;
use App\Http\Requests\Concerns\ValidatesCustomFields;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    use ValidatesAddresses, ValidatesCustomFields;

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('update', $this->route('order'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $current = $this->route('order')->status;

        return [
            // Completed and cancelled orders keep their status; stock was already settled.
            'status' => ['required', $current->isFinal() ? Rule::in([$current->value]) : Rule::in(array_column(OrderStatus::placed(), 'value'))],
            'payment_status' => ['required', Rule::enum(PaymentStatus::class)],
            'payment_method' => ['nullable', Rule::enum(PaymentMethod::class)],
            'shipping_total' => ['required', 'numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'customer_notes' => ['nullable', 'string', 'max:5000'],
            ...$this->addressRules('billing'),
            ...$this->addressRules('shipping'),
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
            'status.in' => 'A completed or cancelled order keeps its status.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function orderAttributes(): array
    {
        return [
            ...$this->safe()->only(['status', 'payment_status', 'payment_method', 'shipping_total', 'notes', 'customer_notes']),
            'billing_address' => $this->address('billing'),
            'shipping_address' => $this->address('shipping'),
        ];
    }

    protected function customFieldSet(): CustomFieldSet
    {
        return CustomFieldSet::Orders;
    }
}
