<?php

namespace App\Http\Requests\Tenant;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Renames a group or adds people to it.
 */
class UpdateGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('manageMembers', $this->route('conversation'));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $members = $this->route('conversation')->participants()->pluck('users.id')->all();

        return [
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'members' => ['sometimes', 'required', 'array', 'min:1'],
            'members.*' => ['integer', 'distinct', Rule::in(User::query()->where('is_active', true)->whereKeyNot($members)->pluck('id')->all())],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'members.required' => 'Choose at least one person to add.',
            'members.*.in' => 'Only active users who are not in the group yet can be added.',
        ];
    }
}
