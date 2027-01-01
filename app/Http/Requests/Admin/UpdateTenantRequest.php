<?php

namespace App\Http\Requests\Admin;

use App\Enums\LayoutType;
use App\Models\Layout;
use App\Models\Theme;
use App\Support\TenantIcon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\Validation\Validator;

class UpdateTenantRequest extends FormRequest
{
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
            'theme_id' => ['nullable', Rule::exists(Theme::class, 'id')],
            'layout_id' => ['required', Rule::exists(Layout::class, 'id')->where('type', LayoutType::App->value)->where('is_active', true)],
            'auth_layout_id' => ['required', Rule::exists(Layout::class, 'id')->where('type', LayoutType::Auth->value)->where('is_active', true)],
            'icon' => ['nullable', File::types(['svg'])->max(512)],
            'remove_icon' => ['boolean'],
        ];
    }

    /**
     * @return list<callable(Validator): void>
     */
    public function after(): array
    {
        return [function (Validator $validator) {
            if ($this->hasFile('icon') && ! $validator->errors()->has('icon') && TenantIcon::sanitize((string) $this->file('icon')->get()) === null) {
                $validator->errors()->add('icon', 'The icon must be a valid SVG image.');
            }
        }];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'theme_id' => 'theme',
            'layout_id' => 'layout',
            'auth_layout_id' => 'auth layout',
            'icon' => 'icon',
        ];
    }
}
