<?php

namespace App\Enums;

use App\Models\Client;
use App\Models\ClientField;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\Ticket;
use App\Models\TicketField;
use Illuminate\Support\Collection;

/**
 * The kinds of extra data staff can define per tenant. The value is the URL segment of its tab.
 */
enum CustomFieldSet: string
{
    case Clients = 'client-fields';
    case Products = 'product-attributes';
    case Tickets = 'ticket-fields';

    /**
     * @return class-string<ClientField|ProductAttribute|TicketField>
     */
    public function model(): string
    {
        return match ($this) {
            self::Clients => ClientField::class,
            self::Products => ProductAttribute::class,
            self::Tickets => TicketField::class,
        };
    }

    /**
     * The model the module is built around, also used to check that the module is active.
     *
     * @return class-string<Client|Product|Ticket>
     */
    public function ownerModel(): string
    {
        return match ($this) {
            self::Clients => Client::class,
            self::Products => Product::class,
            self::Tickets => Ticket::class,
        };
    }

    public function relation(): string
    {
        return match ($this) {
            self::Clients => 'clients',
            self::Products => 'products',
            self::Tickets => 'tickets',
        };
    }

    /**
     * The owner's relation to its field definitions, with the values on the pivot.
     */
    public function ownerRelation(): string
    {
        return match ($this) {
            self::Clients => 'fields',
            self::Products => 'productAttributes',
            self::Tickets => 'ticketFields',
        };
    }

    /**
     * The field definitions of the current tenant, in the order forms show them.
     *
     * @return Collection<int, ClientField|ProductAttribute|TicketField>
     */
    public function fields(): Collection
    {
        return $this->model()::query()->orderBy('display_name')->get();
    }

    public function title(): string
    {
        return match ($this) {
            self::Clients => 'Client fields',
            self::Products => 'Product attributes',
            self::Tickets => 'Ticket fields',
        };
    }

    public function noun(): string
    {
        return match ($this) {
            self::Clients => 'field',
            self::Products => 'attribute',
            self::Tickets => 'field',
        };
    }

    public function owner(): string
    {
        return match ($this) {
            self::Clients => 'client',
            self::Products => 'product',
            self::Tickets => 'ticket',
        };
    }

    public function moduleName(): string
    {
        return match ($this) {
            self::Clients => 'Clients',
            self::Products => 'Products',
            self::Tickets => 'Tickets',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Clients => 'list',
            self::Products => 'tag',
            self::Tickets => 'ticket',
        };
    }

    /**
     * @return array{0: string, 1: string} An example display name and machine name.
     */
    public function example(): array
    {
        return match ($this) {
            self::Clients => ['Company website', 'company_website'],
            self::Products => ['Warranty months', 'warranty_months'],
            self::Tickets => ['Order number', 'order_number'],
        };
    }
}
