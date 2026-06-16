<?php

namespace App\Policies;

use App\Models\ProductType;
use App\Models\User;

class ProductTypePolicy
{
    public function view(User $user, ProductType $productType): bool
    {
        return $user->can('view designs');
    }

    public function create(User $user): bool
    {
        return $user->can('create designs');
    }

    public function update(User $user, ProductType $productType): bool
    {
        return $user->can('edit designs');
    }

    public function delete(User $user, ProductType $productType): bool
    {
        return $user->can('delete designs');
    }
}
