<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class DeleteProductRequest extends FormRequest
{
    protected $errorBag = 'deleteProduct';

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('delete', $this->route('product'));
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
