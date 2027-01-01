<?php

namespace App\Http\Requests\Admin;

use App\Enums\LayoutType;
use App\Models\Layout;
use App\Models\Theme;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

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
        ];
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
        ];
    }
}
