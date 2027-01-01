<?php

namespace App\Enums;

use App\Models\Client;
use App\Models\ClientField;
use App\Models\Product;
use App\Models\ProductAttribute;

/**
 * The kinds of extra data staff can define per tenant. The value is the URL segment of its tab.
 */
enum CustomFieldSet: string
{
    case Clients = 'client-fields';
    case Products = 'product-attributes';

    /**
     * @return class-string<ClientField|ProductAttribute>
     */
    public function model(): string
    {
        return match ($this) {
            self::Clients => ClientField::class,
            self::Products => ProductAttribute::class,
        };
    }

    /**
     * The model the module is built around, also used to check that the module is active.
     *
     * @return class-string<Client|Product>
     */
    public function ownerModel(): string
    {
        return match ($this) {
            self::Clients => Client::class,
            self::Products => Product::class,
        };
    }

    public function relation(): string
    {
        return match ($this) {
            self::Clients => 'clients',
            self::Products => 'products',
        };
    }

    public function title(): string
    {
        return match ($this) {
            self::Clients => 'Client fields',
            self::Products => 'Product attributes',
        };
    }

    public function noun(): string
    {
        return match ($this) {
            self::Clients => 'field',
            self::Products => 'attribute',
        };
    }

    public function owner(): string
    {
        return match ($this) {
            self::Clients => 'client',
            self::Products => 'product',
        };
    }

    public function moduleName(): string
    {
        return match ($this) {
            self::Clients => 'Clients',
            self::Products => 'Products',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::Clients => 'list',
            self::Products => 'tag',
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
        };
    }
}
