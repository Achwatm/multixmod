<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class DeleteTicketCategoryRequest extends FormRequest
{
    protected $errorBag = 'deleteTicketCategory';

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
