<?php

namespace App\Http\Requests\Tenant;

use App\Models\Conversation;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreGroupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->can('createGroup', Conversation::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'members' => ['required', 'array', 'min:1'],
            'members.*' => ['integer', 'distinct', Rule::in(User::query()->where('is_active', true)->whereKeyNot($this->user()->id)->pluck('id')->all())],
            'message' => ['nullable', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'members.required' => 'Add at least one person to the group.',
            'members.*.in' => 'Only active users of this portal can be added.',
        ];
    }
}
