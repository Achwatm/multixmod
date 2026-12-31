<?php

namespace App\Http\Requests\Tenant;

use Illuminate\Foundation\Http\FormRequest;

class ToggleClientStatusRequest extends FormRequest
{
    protected $errorBag = 'toggleClient';

    public function authorize(): bool
    {
        return (bool) $this->user()?->can('toggleStatus', $this->route('client'));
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
