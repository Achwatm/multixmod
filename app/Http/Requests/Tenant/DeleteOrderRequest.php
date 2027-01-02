<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class DeleteOrderRequest extends FormRequest
{
    protected $errorBag = 'deleteOrder';

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('delete', $this->route('order'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'current_password:web'],
        ];
    }
}
