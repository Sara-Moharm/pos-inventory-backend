<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\Response;

class UserPolicy
{
    /**
     * Check if the authenticated user can view the users list.
     */
    public function viewAny(
        User $user
    ): bool {
        return $user->hasRole('owner');
    }

    /**
     * Check if the authenticated user can view a specific user.
     */
    public function view(
        User $user,
        User $targetUser
        ): bool {
        return ($user->hasRole('owner')&& $this->isManagedRole($targetUser)) || $user->id === $targetUser->id;
    }

    /**
     * Only the owner can create manager and employee accounts.
     */
    public function create(
        User $user,
        string $role
        ): bool {
        return $user->hasRole('owner') && in_array($role, ['manager', 'employee'],true);
    }

    /**
     * A user can update their own profile.
     * The owner can also update manager and employee profiles.
     */
    public function update(
        User $user,
        User $targetUser
        ): bool {
        return $user->hasRole('owner')&&$this->isManagedRole($targetUser);
    }

    /**
     * A user can update their own profile.
     */
    public function updateOwnProfile(User $user, User $targetUser): bool
    {
        return $user->id === $targetUser->id;
    }
    
    /**
     * Only the owner can reset the password of managed accounts.
     */
    public function resetPassword(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasRole('owner')
            && $user->id !== $targetUser->id
            && $this->isManagedRole($targetUser);
    }
    /**
     * Only the owner can delete manager and employee accounts.
     */
    public function delete(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasRole('owner') && $this->isManagedRole($targetUser) && $user->id !== $targetUser->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasRole('owner') && $this->isManagedRole($targetUser);
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasRole('owner') && $this->isManagedRole($targetUser) && $user->id !== $targetUser->id;
    }

     /**
     * Only the owner can activate/deactivate managed accounts.
     */
    public function toggleActivationStatus(
        User $user,
        User $targetUser
    ): bool {
        return $user->hasRole('owner')
            && $user->id !== $targetUser->id
            && $this->isManagedRole($targetUser);
    }

    /**
     * Only the owner can change the role of managed accounts.
     */
    public function changeRole(User $user, User $targetUser): bool
    {
        return $user->hasRole('owner')
            && $user->id !== $targetUser->id
            && $this->isManagedRole($targetUser);
    }

    /**
     * Check whether the target account belongs to a manageable role.
     */
    private function isManagedRole(
        User $user
    ): bool {
        return $user->hasAnyRole(['manager', 'employee']);
    }
}
