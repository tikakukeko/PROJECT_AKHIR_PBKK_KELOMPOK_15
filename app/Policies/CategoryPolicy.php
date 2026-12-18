<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;

class CategoryPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->isKoordinator();
    }

    public function create(User $user): bool
    {
        return $user->isKoordinator();
    }

    public function update(User $user, Category $category): bool
    {
        return $user->isKoordinator();
    }

    public function delete(User $user, Category $category): bool
    {
        return $user->isKoordinator();
    }
}
