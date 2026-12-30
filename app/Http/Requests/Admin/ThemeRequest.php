<?php

namespace App\Http\Requests\Admin;

use App\Casts\HexColor;
use App\Models\Theme;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ThemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        $theme = $this->route('theme');

        return (bool) $this->user('staff')?->can($theme ? 'update' : 'create', $theme ?? Theme::class);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255', Rule::unique(Theme::class)->ignore($this->route('theme'))],
        ];

        foreach ($this->colorFields() as $field => $label) {
            $rules[$field] = ['nullable', 'string', 'regex:'.HexColor::PATTERN];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'regex' => 'The :attribute must be a hex color like #6366f1.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return $this->colorFields();
    }

    /**
     * @return array<string, string>
     */
    private function colorFields(): array
    {
        $fields = [];

        foreach (['light', 'dark'] as $mode) {
            foreach (Theme::LABELS as $color => $label) {
                $fields["{$mode}_{$color}"] = strtolower("{$mode} {$label}");
            }
        }

        return $fields;
    }
}
