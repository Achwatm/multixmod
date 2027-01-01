<?php

namespace App\Http\Requests\Tenant;

use App\Enums\Currency;
use App\Enums\CustomFieldSet;
use App\Enums\ProductType;
use App\Http\Requests\Concerns\ValidatesCustomFields;
use App\Models\Product;
use App\Models\ProductCategory;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    use ValidatesCustomFields;

    public function authorize(): bool
    {
        $product = $this->route('product');

        return (bool) ($product ? $this->user()?->can('update', $product) : $this->user()?->can('create', Product::class));
    }

    /**
     * Without a slug one is made from the name, numbered when another product already uses it.
     */
    protected function prepareForValidation(): void
    {
        $slug = Str::slug((string) ($this->input('slug') ?: $this->input('name')));

        if (! $this->filled('slug') && $slug !== '') {
            $base = $slug;
            $taken = Product::query()->whereKeyNot($this->route('product')?->id)->where(fn ($query) => $query->where('slug', $base)->orWhere('slug', 'like', "{$base}-%"))->pluck('slug');

            for ($i = 2; $taken->contains($slug); $i++) {
                $slug = "{$base}-{$i}";
            }
        }

        $this->merge(['slug' => $slug, 'barcode' => preg_replace('/\s+/', '', (string) $this->input('barcode')) ?: null]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $product = $this->route('product');
        $money = ['numeric', 'min:0', 'max:9999999999.99', 'decimal:0,2'];

        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['exclude_without:name', 'required', 'string', 'max:255', 'regex:/^[a-z0-9]+(-[a-z0-9]+)*$/', Rule::notIn(['create', 'categories']), Rule::unique(Product::class)->ignore($product)],
            'sku' => ['nullable', 'string', 'max:64', Rule::unique(Product::class)->ignore($product)],
            'barcode' => ['bail', 'nullable', 'regex:/^(\d{8}|\d{12,14})$/', function (string $attribute, string $value, Closure $fail) {
                if (! self::validGtin($value)) {
                    $fail('The barcode check digit is not correct.');
                }
            }],
            'description' => ['nullable', 'string', 'max:5000'],
            'category_id' => ['nullable', 'integer', Rule::exists(ProductCategory::class, 'id')],
            'type' => ['required', Rule::enum(ProductType::class)],
            'price' => ['required', ...$money],
            'purchase_price' => ['nullable', ...$money],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100', 'decimal:0,2'],
            'currency' => ['required', Rule::enum(Currency::class)],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:2147483647'],
            ...$this->customFieldRules(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.required' => 'The name needs at least one letter or number for the slug.',
            'slug.regex' => 'Use lowercase letters, numbers and single hyphens.',
            'slug.not_in' => 'This slug is reserved, please choose another one.',
            'barcode.regex' => 'Enter an EAN-8, UPC-A, EAN-13 or GTIN-14 code (8, 12, 13 or 14 digits).',
            ...$this->customFieldMessages(),
        ];
    }

    protected function customFieldSet(): CustomFieldSet
    {
        return CustomFieldSet::Products;
    }

    /**
     * The last digit is a check digit: weights 3 and 1 alternate from the right.
     */
    public static function validGtin(string $code): bool
    {
        $digits = array_map('intval', str_split($code));
        $check = array_pop($digits);
        $sum = 0;

        foreach (array_reverse($digits) as $i => $digit) {
            $sum += $digit * ($i % 2 === 0 ? 3 : 1);
        }

        return (10 - $sum % 10) % 10 === $check;
    }
}
