<?php

namespace App\Policies;

use App\Models\Category;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CategoryPolicy
{
    /**
     * Check if the authenticated user can view the categories list.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole('owner');
    }

    /**
     * Check if the authenticated user can view a specific category.
     */
    public function view(User $user, Category $category): bool
    {
        return $user->hasRole('owner');
    }

    /**
     * Check if the authenticated user can create a category.
     */
    public function create(User $user): bool
    {
        return $user->hasRole('owner');
    }

    /**
     * Check if the authenticated user can update a category.
     */
    public function update(User $user, Category $category): bool
    {
        return $user->hasRole('owner');
    }


    /**
     * Check if the authenticated user can activate or deactivate a category.
     */
    public function toggleActivationStatus(
        User $user,
        Category $category
    ): bool {
        return $user->hasRole('owner');
    }

}
