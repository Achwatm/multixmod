<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class ToggleUserStatusRequest extends FormRequest
{
    protected $errorBag = 'toggleUser';

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('toggleStatus', $this->route('user'));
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
