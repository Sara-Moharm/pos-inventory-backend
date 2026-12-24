<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;


class UserService
{
    /**
     * Get all users with pagination.
     */
    
    public function getUsers(array $filters = []): LengthAwarePaginator
    {
        $query = User::query()
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['manager', 'employee']);
            });

        return $this->applyUserFilters($query, $filters)
            ->with(['roles', 'branch'])
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }


    /**
     * Helper method to filter users
     */
    private function applyUserFilters(
        Builder $query,
        array $filters
    ): Builder {

        return $query
            ->when(
                filled($filters['search'] ?? null),
                function ($query) use ($filters) {
                    $search = $filters['search'];

                    $query->where(function ($query) use ($search) {
                        $query->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%")
                            ->orWhereRaw(
                                "CONCAT(first_name, ' ', last_name) LIKE ?",
                                ["%{$search}%"]
                            )
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone_number', 'like', "%{$search}%");
                    });
                }
            )
            ->when(
                filled($filters['role'] ?? null),
                fn ($query) => $query->whereHas('roles', function ($query) use ($filters) {
                    $query->where('name', $filters['role']);
                })
            )
            ->when(
                filled($filters['branch_id'] ?? null),
                fn ($query) => $query->where('branch_id', $filters['branch_id'])
            )
            ->when(
                array_key_exists('is_active', $filters)
                    && $filters['is_active'] !== null,
                fn ($query) => $query->where('is_active', $filters['is_active'])
            );
    }

    /**
     * Create a new manager or employee account.
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {

        $role = $data['role'];
        $branchId = $data['branch_id'] ?? null;

        unset($data['role']);
        unset($data['branch_id']);

        $user = User::create($data);
        
        $user->assignRole($role);
        if ($branchId) {
            $user->branch()->associate($branchId);
            $user->save();
        }

        $this->logActivity(
            $user,
            'Created a new user account',
            ['role' => $role, 'branch_id' => $branchId]
        );

        return $user->load('roles');
        
        });
    }

    /**
     * Update an authenticated user's avatar.
     */
    public function updateAvatar(User $user, UploadedFile $avatar): User
    {
        $oldAvatar = $user->avatar;
        $newAvatar = $avatar->store('avatars', 'public');

        if (! $newAvatar) {
            throw new RuntimeException('Failed to upload avatar.');
        }

        try {
            $user->update([
                'avatar' => $newAvatar,
            ]);

            $this->logActivity(
                $user,
                'Updated user avatar',
                ["changed_fields" => ['avatar']]
            );

            if ($oldAvatar) {
                Storage::disk('public')->delete($oldAvatar);
            }

            return $user->refresh()->load('roles');
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newAvatar);

            throw $exception;
        }
    }

    /**
     * Remove an authenticated user's avatar
     */
    public function removeAvatar(User $user): User
    {
        if (! $user->avatar) {
            return $user->load('roles');
        }

        $oldAvatar = $user->avatar;

        DB::transaction(function () use ($user) {
            $user->update([
                'avatar' => null,
            ]);
        });

        Storage::disk('public')->delete($oldAvatar);

        $this->logActivity(
            $user,
            'Removed user avatar'
        );

        return $user->refresh()->load('roles');
    }

    /**
     * Update a user's personal information by the owner.
     */
    public function updateUserPersonalInfo(
        User $user,
        array $data
    ): User {
        return $this->updatePersonalInfo($user, $data);
    }

    /**
     * Update an authenticated user's personal information.
     */
    public function updateOwnPersonalInfo(
        User $user,
        array $data
    ): User {
        if (! $user->hasRole('owner') && array_key_exists('email', $data)) {
            throw ValidationException::withMessages([
                'email' => 'You are not allowed to change your email address.',
            ]);
        }

        return $this->updatePersonalInfo($user, $data);
    }

    /**
     * Helper method to update personal information.
     */

    private function updatePersonalInfo(
        User $user,
        array $data
    ): User {
        return DB::transaction(function () use ($user, $data) {

            $user->fill($data);

            if (! $user->isDirty()) {
                return $user->load('roles');
            }

            $changedFields = array_keys($user->getDirty());

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->save();

            $this->logActivity(
                $user,
                'Updated personal information',
                [
                    'changed_fields' => $changedFields,
                ]
            );

            return $user->refresh()->load('roles');
        });
    }

    /**
     * Update an authenticated user's password.
     */
    public function updateOwnPassword(
        User $user,
        string $password
    ): User {
        return $this->updatePassword(
            $user,
            $password,
            'Changed own password'
        );
    }

    /**
     * Reset a user's password by the owner.
     */
    public function resetUserPassword(
        User $user,
        string $password
    ): User {
        return $this->updatePassword(
            $user,
            $password,
            'Reset user password',
            true
        );
    }

    /**
     * Helper method to update a user's password and log the activity.
     */
    private function updatePassword(
        User $user,
        string $password,
        string $description,
        bool $invalidateSessions = false
    ): User {
        return DB::transaction(function () use (
            $user,
            $password,
            $description,
            $invalidateSessions
        ) {
            $user->password = $password;

            if (! $user->isDirty('password')) {
                return $user->load('roles');
            }

            $user->save();

            if ($invalidateSessions) {
                DB::table('sessions')
                    ->where('user_id', $user->id)
                    ->delete();
            }
            $this->logActivity(
                $user,
                $description
            );


            return $user->refresh()->load('roles');
        });
    }
    /**
     * Activate or deactivate a user account.
     */
    public function toggleActivationStatus(User $user): User
    {
        return DB::transaction(function () use ($user) {

            $user->is_active = !$user->is_active;

            $user->save();
            $this->logActivity(
                $user,
                $user->is_active
                    ? 'Activated user account'
                    : 'Deactivated user account',
                ['is_active' => $user->is_active]
            );

            return $user->load('roles');
        });
    }

    /**
     * Change the role of a user account. by the owner.
     * Only manager and employee roles can be assigned.
     */

    public function changeRole(User $user, string $newRole): User
    {
        // Only manager and employee roles can be assigned.
        if (! in_array($newRole, ['manager', 'employee'], true)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'role' => 'The selected role is invalid.',
            ]);
        }

        return DB::transaction(function () use ($user, $newRole) {

            $oldRole = $user->getRoleNames()->first();

            // Avoid unnecessary updates and activity logs.
            if ($oldRole === $newRole) {
                return $user->load('roles');
            }

            // Replace the current role with the new role.
            $user->syncRoles([$newRole]);

            // Record the role change.
            $this->logActivity(
                $user,
                'Changed user role',
                [
                    'old_role' => $oldRole,
                    'new_role' => $newRole,
                ]
            );

            return $user->load('roles');
        });
    }


    /**
     * Soft delete a user account.
     */
    public function deleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {

            $this->logActivity(
                $user,
                'Moved user account to trash'
            );
            return $user->delete();
        });
    }
     /**
     * Get trashed users
     */
    public function getTrashedUsers(array $filters = []): LengthAwarePaginator
    {
        $query = User::onlyTrashed()
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['manager', 'employee']);
            });

        return $this->applyUserFilters($query, $filters)
            ->with(['roles', 'branch'])
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Restore a soft-deleted user account.
     */
    public function restoreUser(User $user): User
    {
        return DB::transaction(function () use ($user) {

            $user->restore();

            $this->logActivity(
                $user,
                'Restored user account'
            );
            return $user->load('roles');
        });
    }

    /**
     * Permanently delete a user account.
     */
    public function forceDeleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {

            $this->logActivity(
                $user,
                'Permanently deleted user account',
                ['email' => $user->email]
            );

            $this->logActivity(
                $user,
                'Permanently deleted user account',
                ['email' => $user->email]
            );

            return (bool) $user->forceDelete();
        });
    }

    /**
     * Log an activity related to a user.
     */
    private function logActivity(
    User $user,
        string $description,
        array $properties = []
    ): void {
        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->withProperties($properties)
            ->log($description);
    }
}
