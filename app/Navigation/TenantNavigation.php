<?php

namespace App\Navigation;

use App\Models\Client;
use App\Models\Conversation;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class TenantNavigation
{
    /**
     * @return list<array<string, mixed>>
     */
    protected static function definition(): array
    {
        return [
            ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'home', 'route' => 'tenant.dashboard', 'description' => 'Your overview'],
            ['key' => 'clients', 'label' => 'Clients', 'icon' => 'briefcase', 'route' => 'tenant.clients.index', 'pattern' => 'tenant.clients.*', 'description' => 'Client companies and contact people', 'can' => ['viewAny', Client::class]],
            ['key' => 'products', 'label' => 'Products', 'icon' => 'package', 'route' => 'tenant.products.index', 'pattern' => 'tenant.products.*', 'description' => 'Products, services and their categories', 'can' => ['viewAny', Product::class]],
            ['key' => 'orders', 'label' => 'Orders', 'icon' => 'clipboard', 'route' => 'tenant.orders.index', 'pattern' => 'tenant.orders.*', 'description' => 'Placed orders and their status', 'can' => ['viewAny', Order::class]],
            ['key' => 'invoices', 'label' => 'Invoices', 'icon' => 'receipt', 'route' => 'tenant.invoices.index', 'pattern' => 'tenant.invoices.*', 'description' => 'Invoices, drafts and payments', 'can' => ['viewAny', Invoice::class]],
            ['key' => 'tickets', 'label' => 'Tickets', 'icon' => 'ticket', 'route' => 'tenant.tickets.index', 'pattern' => 'tenant.tickets.*', 'description' => 'Support requests and their status', 'can' => ['viewAny', Ticket::class]],
            ['key' => 'messages', 'label' => 'Messages', 'icon' => 'message', 'route' => 'tenant.messages', 'pattern' => 'tenant.messages*', 'description' => 'Direct and group chats', 'can' => ['viewAny', Conversation::class]],
            ['key' => 'users', 'label' => 'Users', 'icon' => 'users', 'route' => 'tenant.users.index', 'pattern' => 'tenant.users.*', 'description' => 'People with access to this portal', 'can' => ['viewAny', User::class]],
            ['key' => 'account', 'label' => 'Account', 'icon' => 'user', 'children' => [
                ['key' => 'profile', 'label' => 'Profile', 'icon' => 'user', 'route' => 'tenant.profile', 'description' => 'Name, email and password'],
            ]],
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function groups(): array
    {
        $items = array_filter(static::definition(), fn (array $item) => ! isset($item['can']) || Gate::allows(...$item['can']));

        return array_values(array_map(static::resolve(...), $items));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function links(): array
    {
        $links = [];

        foreach (static::groups() as $item) {
            array_push($links, ...($item['children'] ?: [$item]));
        }

        return $links;
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    protected static function resolve(array $item): array
    {
        $children = array_map(static::resolve(...), $item['children'] ?? []);

        return [
            ...$item,
            'url' => isset($item['route']) ? route($item['route']) : null,
            'children' => $children,
            'active' => isset($item['route'])
                ? request()->routeIs($item['pattern'] ?? $item['route'])
                : in_array(true, array_column($children, 'active'), true),
        ];
    }
}
