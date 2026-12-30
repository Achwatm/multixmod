<?php

namespace App\Http\Requests\Admin;

use App\Enums\StaffRole;
use App\Models\Staff;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AssignTenantStaffRequest extends FormRequest
{
    protected $errorBag = 'assignStaff';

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
            'staff_id' => [
                'required',
                'integer',
                Rule::exists(Staff::class, 'id'),
                function (string $attribute, mixed $value, Closure $fail) {
                    if (Staff::whereKey($value)->where('role', StaffRole::Admin->value)->exists()) {
                        $fail('Admins already have access to every tenant and cannot be assigned.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'staff_id.exists' => 'The selected staff member does not exist.',
        ];
    }
}
