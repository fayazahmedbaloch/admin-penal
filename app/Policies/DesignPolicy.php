<?php

namespace App\Policies;

use App\Models\Design;
use App\Models\User;

class DesignPolicy
{
    public function view(User $user, Design $design): bool
    {
        return $user->can('view designs');
    }

    public function create(User $user): bool
    {
        return $user->can('create designs');
    }

    public function update(User $user, Design $design): bool
    {
        return $user->can('edit designs');
    }

    public function delete(User $user, Design $design): bool
    {
        return $user->can('delete designs');
    }
}
