<?php

namespace App\Http\Requests\Concerns;

use App\Enums\CustomFieldSet;
use App\Models\ClientField;
use App\Models\ProductAttribute;
use App\Models\TicketField;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/**
 * Validates the tenant's extra fields sent as fields[machine_name] and saves them to the owner's pivot table.
 */
trait ValidatesCustomFields
{
    /** @var Collection<int, ClientField|ProductAttribute|TicketField>|null */
    private ?Collection $customFields = null;

    abstract protected function customFieldSet(): CustomFieldSet;

    /**
     * @return Collection<int, ClientField|ProductAttribute|TicketField>
     */
    public function customFields(): Collection
    {
        return $this->customFields ??= $this->customFieldSet()->fields();
    }

    /**
     * @return array<string, mixed>
     */
    protected function customFieldRules(): array
    {
        return [
            'fields' => ['nullable', 'array'],
            ...$this->customFields()->mapWithKeys(fn ($field) => ["fields.{$field->machine_name}" => ['nullable', ...$field->type->rules()]]),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return $this->customFields()->mapWithKeys(fn ($field) => ["fields.{$field->machine_name}" => $field->display_name])->all();
    }

    /**
     * @return array<string, string>
     */
    protected function customFieldMessages(): array
    {
        return ['fields.*.date_format' => 'The :attribute field must be a valid date.'];
    }

    /**
     * The validated data of the model itself, without the extra fields.
     *
     * @return array<string, mixed>
     */
    public function modelAttributes(): array
    {
        return $this->safe()->except('fields');
    }

    /**
     * Stores the filled values; emptied fields lose their value.
     */
    public function syncCustomFields(Model $owner): void
    {
        $owner->{$this->customFieldSet()->ownerRelation()}()->sync(
            $this->customFields()
                ->mapWithKeys(fn ($field) => [$field->id => $this->validated("fields.{$field->machine_name}")])
                ->reject(fn ($value) => $value === null || $value === '')
                ->map(fn ($value) => ['value' => (string) $value])
                ->all()
        );
    }
}
