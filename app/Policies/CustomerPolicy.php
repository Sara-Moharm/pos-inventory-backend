<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CustomerPolicy
{
    /**
     * Check if the authenticated user can view the customers list.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Check if the authenticated user can view a specific customer.
     */
    public function view(User $user, Customer $customer): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can create customer accounts.
     */
    public function create(User $user): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can update customer accounts.
     */
    public function update(User $user, Customer $customer): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can delete customer accounts.
     */
    public function delete(User $user, Customer $customer): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only the owner and manager can restore customer accounts.
     */
    public function restore(User $user, Customer $customer): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Customer $customer): bool
    {
        return $user->hasAnyRole(['owner', 'manager']);
    }

    /**
     * Only Owner can activate or deactivate the customer account
     */
    public function toggleActivationStatus(User $user, Customer $customer): bool
    {
        return $user->hasAnyRole(['owner']);
    }
}
