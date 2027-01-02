<?php

namespace App\Http\Requests\Tenant;

use App\Models\Order;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCartItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        $item = $this->route('item');

        return (bool) $this->user()?->can('buy', Order::class) && $item->order->isCart() && $item->order->created_by === $this->user()->id;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->isMethod('delete') ? [] : [
            'quantity' => ['required', 'integer', 'min:1', 'max:9999'],
        ];
    }
}
