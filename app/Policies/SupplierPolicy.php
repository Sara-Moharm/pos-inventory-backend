<?php

namespace App\Policies;

use App\Models\Supplier;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class SupplierPolicy
{
    /**
     * Check if the authenticated user can view the suppliers list.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Check if the authenticated user can view a specific supplier
     */
    public function view(User $user, Supplier $supplier): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can create supplier accounts.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can update supplier accounts.
     */
    public function update(User $user, Supplier $supplier): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can delete customer accounts.
     */
    public function delete(User $user, Supplier $supplier): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can restore supplier accounts.
     */
    public function restore(User $user, Supplier $supplier): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Supplier $supplier): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only owner can activate or deactivate supplier account
     */
    public function toggleActivationStatus(
        User $user,
        Supplier $supplier
    ): bool {
        return $user->hasRole('owner');
    }
}
