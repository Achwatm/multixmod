<?php

namespace App\Http\Requests\Tenant;

use App\Enums\TenantRole;
use App\Enums\TicketPriority;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\TicketField;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class TicketRequest extends FormRequest
{
    /** @var Collection<int, TicketField>|null */
    private ?Collection $ticketFields = null;

    public function authorize(): bool
    {
        $ticket = $this->route('ticket');

        return (bool) ($ticket ? $this->user()?->can('update', $ticket) : $this->user()?->can('create', Ticket::class));
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:65000'],
            'category_id' => ['nullable', 'integer', Rule::exists(TicketCategory::class, 'id')],
            'priority' => ['required', Rule::enum(TicketPriority::class)],
            'fields' => ['nullable', 'array'],
            ...$this->ticketFields()->mapWithKeys(fn (TicketField $field) => ["fields.{$field->machine_name}" => ['nullable', ...$field->type->rules()]]),
        ];

        if (! $this->isAgent()) {
            return $rules;
        }

        return [
            ...$rules,
            'requester_id' => ['required', 'integer', Rule::exists(User::class, 'id')],
            'assigned_to' => ['nullable', 'integer', Rule::exists(User::class, 'id')->whereIn('role', [TenantRole::Admin->value, TenantRole::Employee->value])],
            'status' => ['required', Rule::enum(TicketStatus::class)],
            'source' => ['required', Rule::enum(TicketSource::class)],
            'due_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return $this->ticketFields()->mapWithKeys(fn (TicketField $field) => ["fields.{$field->machine_name}" => $field->display_name])->all();
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'assigned_to.exists' => 'Tickets can only be assigned to admins and employees.',
            'fields.*.date_format' => 'The :attribute field must be a valid date.',
        ];
    }

    /**
     * Clients only choose what the ticket is about; the rest is set for them.
     *
     * @return array<string, mixed>
     */
    public function ticketAttributes(): array
    {
        $attributes = $this->safe()->except('fields');

        if ($this->isAgent()) {
            return $attributes;
        }

        return [...$attributes, 'requester_id' => $this->user()->id, 'source' => TicketSource::Web, 'status' => TicketStatus::Open];
    }

    /**
     * The filled ticket fields as pivot rows for sync(), keyed by field id.
     *
     * @return array<int, array{value: string}>
     */
    public function ticketFieldValues(): array
    {
        return $this->ticketFields()
            ->mapWithKeys(fn (TicketField $field) => [$field->id => $this->validated("fields.{$field->machine_name}")])
            ->reject(fn ($value) => $value === null || $value === '')
            ->map(fn ($value) => ['value' => (string) $value])
            ->all();
    }

    /**
     * @return Collection<int, TicketField>
     */
    public function ticketFields(): Collection
    {
        return $this->ticketFields ??= TicketField::query()->orderBy('display_name')->get();
    }

    public function isAgent(): bool
    {
        return $this->user()->hasRole(TenantRole::Admin, TenantRole::Employee);
    }
}
