<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class DeleteProductCategoryRequest extends FormRequest
{
    protected $errorBag = 'deleteCategory';

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('delete', $this->route('category'));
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
