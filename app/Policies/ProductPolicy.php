<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\Product;
use App\Models\Tenant;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(TenantRole::Admin, TenantRole::Employee) && (bool) Tenant::current()?->hasModule(Product::class);
    }

    public function view(User $user, Product $product): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Product $product): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Product $product): bool
    {
        return $this->viewAny($user);
    }
}
