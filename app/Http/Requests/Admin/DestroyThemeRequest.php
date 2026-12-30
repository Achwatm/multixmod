<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class DestroyThemeRequest extends FormRequest
{
    protected $errorBag = 'deleteTheme';

    public function authorize(): bool
    {
        return (bool) $this->user('staff')?->can('delete', $this->route('theme'));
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
