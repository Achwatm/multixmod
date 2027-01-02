<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Order;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;

class ProductPolicy
{
    /**
     * Admins and employees manage the catalog; with the Orders module clients can browse it to buy.
     */
    public function viewAny(User $user): bool
    {
        return $this->manage($user) || ($user->hasRole(TenantRole::Client) && (bool) Tenant::current()?->hasModule(Order::class) && $this->moduleActive());
    }

    public function view(User $user, Product $product): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->manage($user);
    }

    public function update(User $user, Product $product): bool
    {
        return $this->manage($user);
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->manage($user);
    }

    private function manage(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee) && $this->moduleActive();
    }

    private function moduleActive(): bool
    {
        return (bool) Tenant::current()?->hasModule(Product::class);
    }
}
