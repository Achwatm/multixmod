<?php

namespace App\Http\Requests\Admin;

use App\Enums\FieldType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class CustomFieldRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user('staff')?->can('update', $this->route('tenant'));
    }

    /**
     * The unique rule reads the tenant's database, so validation runs with the tenant made current.
     */
    public function validateResolved(): void
    {
        $this->route('tenant')->execute(fn () => parent::validateResolved());
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->route('field')) {
            return ['display_name' => ['required', 'string', 'max:255']];
        }

        $set = $this->route('fieldSet');

        return [
            'display_name' => ['required', 'string', 'max:255'],
            'machine_name' => [
                'required', 'string', 'max:64', 'regex:/^[a-z][a-z0-9_]*$/',
                Rule::notIn(Schema::connection('tenant')->getColumnListing((new ($set->ownerModel()))->getTable())),
                Rule::unique($set->model()),
            ],
            'type' => ['required', Rule::enum(FieldType::class)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        $owner = ucfirst($this->route('fieldSet')->owner());

        return [
            'machine_name.regex' => 'Use lowercase letters, numbers and underscores, starting with a letter.',
            'machine_name.not_in' => "{$owner}s already have a column with this name.",
        ];
    }
}
