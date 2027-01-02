<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return (bool) Tenant::current()?->hasModule(Order::class);
    }

    /**
     * Every signed-in user has a cart when there is a product catalog to buy from.
     */
    public function buy(User $user): bool
    {
        return $this->viewAny($user) && (bool) Tenant::current()?->hasModule(Product::class);
    }

    public function view(User $user, Order $order): bool
    {
        return $this->viewAny($user) && ! $order->isCart() && ($this->isAgent($user) || $order->created_by === $user->id);
    }

    public function update(User $user, Order $order): bool
    {
        return $this->viewAny($user) && ! $order->isCart() && $this->isAgent($user);
    }

    public function delete(User $user, Order $order): bool
    {
        return $this->update($user, $order);
    }

    /**
     * Only admins and employees place orders for a client from the Clients list.
     */
    public function chooseClient(User $user): bool
    {
        return $this->isAgent($user);
    }

    private function isAgent(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee);
    }
}
