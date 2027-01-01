<?php

namespace App\Http\Requests\Tenant;

use App\Enums\CustomFieldSet;
use App\Enums\TenantRole;
use App\Enums\TicketPriority;
use App\Enums\TicketSource;
use App\Enums\TicketStatus;
use App\Http\Requests\Concerns\ValidatesCustomFields;
use App\Models\Ticket;
use App\Models\TicketCategory;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TicketRequest extends FormRequest
{
    use ValidatesCustomFields;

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
            ...$this->customFieldRules(),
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
    public function messages(): array
    {
        return [
            'assigned_to.exists' => 'Tickets can only be assigned to admins and employees.',
            ...$this->customFieldMessages(),
        ];
    }

    /**
     * Clients only choose what the ticket is about; the rest is set for them.
     *
     * @return array<string, mixed>
     */
    public function ticketAttributes(): array
    {
        $attributes = $this->modelAttributes();

        if ($this->isAgent()) {
            return $attributes;
        }

        return [...$attributes, 'requester_id' => $this->user()->id, 'source' => TicketSource::Web, 'status' => TicketStatus::Open];
    }

    public function isAgent(): bool
    {
        return $this->user()->hasRole(TenantRole::Admin, TenantRole::Employee);
    }

    protected function customFieldSet(): CustomFieldSet
    {
        return CustomFieldSet::Tickets;
    }
}
