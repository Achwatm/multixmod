<?php

namespace App\Http\Requests\Tenant;

use App\Models\ProductCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ProductCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        $category = $this->route('category');

        return (bool) ($category ? $this->user()?->can('update', $category) : $this->user()?->can('create', ProductCategory::class));
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['slug' => Str::slug((string) $this->input('name'))]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['exclude_without:name', 'required', 'string', 'max:120', Rule::unique(ProductCategory::class)->ignore($this->route('category'))],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'slug.required' => 'The name needs at least one letter or number.',
            'slug.unique' => 'A category with this name already exists.',
        ];
    }
}
