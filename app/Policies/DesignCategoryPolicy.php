<?php

namespace App\Policies;

use App\Models\DesignCategory;
use App\Models\User;

class DesignCategoryPolicy
{
    public function view(User $user, DesignCategory $category): bool
    {
        return $user->can('view designs');
    }

    public function create(User $user): bool
    {
        return $user->can('create designs');
    }

    public function update(User $user, DesignCategory $category): bool
    {
        return $user->can('edit designs');
    }

    public function delete(User $user, DesignCategory $category): bool
    {
        return $user->can('delete designs');
    }
}
