<?php

namespace App\Http\Requests\Tenant;

use App\Enums\Currency;
use App\Enums\PaymentMethod;
use App\Enums\TenantRole;
use App\Http\Requests\Concerns\ValidatesAddresses;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Creates or changes a draft invoice. Sending action=issue also issues it.
 */
class InvoiceRequest extends FormRequest
{
    use ValidatesAddresses;

    public function authorize(): bool
    {
        $invoice = $this->route('invoice');

        return (bool) ($invoice ? $this->user()?->can('update', $invoice) : $this->user()?->can('create', Invoice::class));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'client_id' => self::clientsActive() ? ['nullable', 'integer', Rule::exists(Client::class, 'id')] : ['prohibited'],
            'customer_id' => ['nullable', 'integer', Rule::exists(User::class, 'id')->where('role', TenantRole::Client->value)],
            ...$this->addressRules('buyer', true),
            'buyer.email' => ['nullable', 'email', 'max:255'],
            'currency' => ['required', Rule::enum(Currency::class)],
            'payment_method' => ['nullable', Rule::enum(PaymentMethod::class)],
            'issue_date' => ['required', 'date'],
            'sale_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:issue_date'],
            'notes' => ['nullable', 'string', 'max:5000'],
            'items' => ['required', 'array', 'min:1', 'max:100'],
            'items.*.product_id' => self::productsActive() ? ['nullable', 'integer', Rule::exists(Product::class, 'id')] : ['prohibited'],
            'items.*.name' => ['required', 'string', 'max:255'],
            'items.*.sku' => ['nullable', 'string', 'max:100'],
            'items.*.quantity' => ['required', 'numeric', 'gt:0', 'max:999999'],
            'items.*.unit' => ['required', 'string', 'max:20'],
            'items.*.unit_price' => ['required', 'numeric', 'min:0', 'max:99999999'],
            'items.*.discount_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'items.*.tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'action' => ['nullable', 'in:save,issue'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            ...$this->addressAttributes('buyer'),
            'buyer.email' => 'email',
            'customer_id' => 'portal account',
            'items.*.name' => 'description',
            'items.*.quantity' => 'quantity',
            'items.*.unit' => 'unit',
            'items.*.unit_price' => 'price',
            'items.*.discount_percent' => 'discount',
            'items.*.tax_rate' => 'VAT rate',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return ['items.required' => 'Add at least one line to the invoice.'];
    }

    /**
     * @return array<string, mixed>
     */
    public function invoiceAttributes(): array
    {
        return [
            'client_id' => $this->validated('client_id'),
            'customer_id' => $this->validated('customer_id'),
            'buyer' => [...($this->address('buyer') ?? []), ...array_filter(['email' => trim((string) $this->validated('buyer.email'))])],
            'currency' => $this->validated('currency'),
            'payment_method' => $this->validated('payment_method'),
            'issue_date' => $this->validated('issue_date'),
            'sale_date' => $this->validated('sale_date'),
            'due_date' => $this->validated('due_date'),
            'notes' => $this->validated('notes'),
        ];
    }

    /**
     * The lines in the order they were sent.
     *
     * @return list<array<string, mixed>>
     */
    public function items(): array
    {
        return collect($this->validated('items'))->values()->map(fn (array $item, int $position) => [
            'product_id' => $item['product_id'] ?? null,
            'name' => trim($item['name']),
            'sku' => filled($item['sku'] ?? null) ? trim($item['sku']) : null,
            'quantity' => $item['quantity'],
            'unit' => trim($item['unit']),
            'unit_price' => $item['unit_price'],
            'discount_percent' => $item['discount_percent'] ?? 0,
            'tax_rate' => $item['tax_rate'],
            'position' => $position,
        ])->all();
    }

    public function wantsIssue(): bool
    {
        return $this->validated('action') === 'issue';
    }

    public static function clientsActive(): bool
    {
        return (bool) Tenant::current()?->hasModule(Client::class);
    }

    public static function productsActive(): bool
    {
        return (bool) Tenant::current()?->hasModule(Product::class);
    }
}
