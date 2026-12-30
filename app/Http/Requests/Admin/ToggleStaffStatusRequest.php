<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class ToggleStaffStatusRequest extends FormRequest
{
    protected $errorBag = 'toggleStaff';

    public function authorize(): bool
    {
        return (bool) $this->user('staff')?->can('toggleStatus', $this->route('staff'));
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
