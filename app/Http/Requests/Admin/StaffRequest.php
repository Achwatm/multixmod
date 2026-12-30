<?php

namespace App\Http\Requests\Admin;

use App\Enums\StaffRole;
use App\Models\Staff;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class StaffRequest extends FormRequest
{
    public function authorize(): bool
    {
        $member = $this->route('staff');

        return (bool) $this->user('staff')?->can($member ? 'update' : 'create', $member ?? Staff::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $member = $this->route('staff');
        $roles = $member?->is($this->user('staff'))
            ? [$member->role]
            : $this->user('staff')->assignableRoles();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(Staff::class)->ignore($member)],
            'role' => ['required', Rule::in(array_map(fn (StaffRole $role) => $role->value, $roles))],
            'password' => [$member ? 'nullable' : 'required', 'confirmed', Password::defaults()],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'role.in' => 'You are not allowed to give this role.',
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function staffAttributes(): array
    {
        return array_filter($this->validated(), fn ($value, $key) => $key !== 'password' || filled($value), ARRAY_FILTER_USE_BOTH);
    }
}
