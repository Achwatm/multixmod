<?php

namespace App\Http\Requests\Tenant;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('buy', Order::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['required', 'integer', Rule::exists(Product::class, 'id')],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:9999'],
        ];
    }
}
