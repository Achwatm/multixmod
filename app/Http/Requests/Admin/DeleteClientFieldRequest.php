<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DeleteClientFieldRequest extends FormRequest
{
    protected $errorBag = 'deleteClientField';

    public function authorize(): bool
    {
        return (bool) $this->user('staff')?->can('update', $this->route('tenant'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'password' => ['required', 'current_password:staff'],
        ];
    }
}
