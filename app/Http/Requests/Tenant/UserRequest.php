<?php

namespace App\Http\Requests\Tenant;

use App\Enums\TenantRole;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        $member = $this->route('user');

        return (bool) $this->user()?->can($member ? 'update' : 'create', $member ?? User::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $member = $this->route('user');
        $roles = $member?->is($this->user())
            ? [$member->role]
            : $this->user()->assignableRoles();

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique(User::class)->ignore($member)],
            'role' => ['required', Rule::in(array_map(fn (TenantRole $role) => $role->value, $roles))],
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

    public function role(): TenantRole
    {
        return TenantRole::from($this->validated('role'));
    }

    /**
     * Role is left out: it isn't fillable on User, so it is set with role().
     *
     * @return array<string, mixed>
     */
    public function userAttributes(): array
    {
        return array_filter(
            $this->safe()->except('role'),
            fn ($value, $key) => $key !== 'password' || filled($value),
            ARRAY_FILTER_USE_BOTH,
        );
    }
}
