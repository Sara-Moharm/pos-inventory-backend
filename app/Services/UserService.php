<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Hash;

class UserService
{
    /**
     * Get all users with pagination.
     */
    public function getAllUsers(int $perPage = 10)
    {
        return User::query()
            ->with('roles')
            ->whereHas('roles', function ($query) {
                $query->whereIn('name', ['manager', 'employee']);
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get a specific user by ID.
     */
    public function getUserById(int $id): User
    {
        
        return User::with('roles')->findOrFail($id);
    }

    /**
     * Create a new manager or employee account.
     */
    public function createUser(array $data): User
    {
        return DB::transaction(function () use ($data) {

        $role = $data['role'];

        unset($data['role']);

        $user = User::create($data);

        $user->assignRole($role);

        activity()
            ->causedBy(auth()->user())
            ->performedOn($user)
            ->withProperties([
                'role' => $role,
            ])
            ->log('Created a new user account');

        return $user->load('roles');
        
        });
    }

    // Helper method to handle user data updates, including avatar management and activity logging.

    // private function updateUserData(
    //     User $user,
    //     array $data,
    //     array $allowedFields,
    //     string $activityDescription
    // ): User {
    //     $data = array_intersect_key(
    //         $data,
    //         array_flip($allowedFields)
    //     );

    //     $oldAvatarPath = $user->avatar;
    //     $newAvatarPath = null;

    //     // Store the new avatar if one was uploaded.
    //     if (
    //         isset($data['avatar']) &&
    //         $data['avatar'] instanceof UploadedFile
    //     ) {
    //         $newAvatarPath = $data['avatar']->store(
    //             'avatars',
    //             'public'
    //         );

    //         $data['avatar'] = $newAvatarPath;
    //     }

    //     try {
    //         $updatedUser = DB::transaction(function () use (
    //             $user,
    //             $data,
    //             $activityDescription
    //         ) {
    //             $user->fill($data);

    //             $changedFields = array_diff(
    //                 array_keys($user->getDirty()),
    //                 ['password']
    //             );

    //             $passwordChanged = $user->isDirty('password');

    //             $user->save();

    //             if ($user->wasChanged()) {
    //                 activity()
    //                     ->causedBy(auth()->user())
    //                     ->performedOn($user)
    //                     ->withProperties([
    //                         'changed_fields' => array_values($changedFields),
    //                         'password_changed' => $passwordChanged,
    //                     ])
    //                     ->log($activityDescription);
    //             }

    //             return $user->load('roles');
    //         });
    //     } catch (\Throwable $exception) {

    //         // Delete the newly uploaded avatar if the update fails.
    //         if ($newAvatarPath) {
    //             Storage::disk('public')->delete($newAvatarPath);
    //         }

    //         throw $exception;
    //     }

    //     // Delete the old avatar only after the database update succeeds.
    //     if (
    //         array_key_exists('avatar', $data) &&
    //         $oldAvatarPath &&
    //         $oldAvatarPath !== $newAvatarPath
    //     ) {
    //         Storage::disk('public')->delete($oldAvatarPath);
    //     }

    //     return $updatedUser;
    // }


    private function updateUserData(
        User $user,
        array $data,
        array $allowedFields,
        string $activityDescription
    ): User {
        // Only allow explicitly permitted fields.
        $data = array_intersect_key(
            $data,
            array_flip($allowedFields)
        );

        $oldAvatarPath = $user->avatar;
        $newAvatarPath = null;

        // Handle avatar upload.
        if (array_key_exists('avatar', $data)) {

            if ($data['avatar'] instanceof UploadedFile) {

                $newAvatarPath = $data['avatar']->store(
                    'avatars',
                    'public'
                );

                if (! $newAvatarPath) {
                    throw new \RuntimeException('Failed to upload avatar.');
                }

                $data['avatar'] = $newAvatarPath;

            } elseif ($data['avatar'] !== null) {

                throw new \InvalidArgumentException(
                    'Avatar must be a valid uploaded file or null.'
                );
            }
        }

        try {
            $updatedUser = DB::transaction(function () use (
                $user,
                $data,
                $activityDescription
            ) {
                $user->fill($data);

                // Reset email verification if the email has changed.
                if (
                    array_key_exists('email', $data) &&
                    $user->isDirty('email')
                ) {
                    $user->email_verified_at = null;
                }

                // Capture actual changes before saving.
                $changedFields = array_diff(
                    array_keys($user->getDirty()),
                    ['password']
                );

                $passwordChanged = $user->isDirty('password');

                $user->save();

                // Log activity only when something actually changed.
                if ($user->wasChanged()) {
                    activity()
                        ->causedBy(auth()->user())
                        ->performedOn($user)
                        ->withProperties([
                            'changed_fields' => array_values($changedFields),
                            'password_changed' => $passwordChanged,
                        ])
                        ->log($activityDescription);
                }

                return $user->load('roles');
            });

        } catch (\Throwable $exception) {

            // Roll back the newly uploaded file if the update fails.
            if ($newAvatarPath) {
                Storage::disk('public')->delete($newAvatarPath);
            }

            throw $exception;
        }

        // Delete the previous avatar only after a successful DB update.
        if (
            array_key_exists('avatar', $data) &&
            $oldAvatarPath &&
            $oldAvatarPath !== $newAvatarPath
        ) {
            Storage::disk('public')->delete($oldAvatarPath);
        }

        return $updatedUser;
    }


    /**
     * Update a user's profile by the owner.
     */
    // public function updateUser(User $user, array $data): User
    // {
    //     return DB::transaction(function () use ($user, $data) {

    //         $allowedFields = [
    //             'avatar',
    //             'first_name',
    //             'last_name',
    //             'email',
    //             'phone_number',
    //             'password',
    //         ];

    //         $data = array_intersect_key(
    //             $data,
    //             array_flip($allowedFields)
    //         );

    //         $user->fill($data);

    //         $changedFields = array_diff(
    //             array_keys($user->getDirty()),
    //             ['password']
    //         );

    //         $passwordChanged = $user->isDirty('password');

    //         $user->save();

    //         if ($user->wasChanged()) {
    //             activity()
    //                 ->causedBy(auth()->user())
    //                 ->performedOn($user)
    //                 ->withProperties([
    //                     'changed_fields' => array_values($changedFields),
    //                     'password_changed' => $passwordChanged,
    //                 ])
    //                 ->log('Updated user account');
    //         }

    //         return $user->load('roles');
    //     });
    // }
    public function updateUser(User $user, array $data): User
    {
        return $this->updateUserData(
            $user,
            $data,
            [
                'avatar',
                'first_name',
                'last_name',
                'email',
                'phone_number',
                'password',
            ],
            'Updated user account'
        );
    }

    /**
     * Update a user's profile by the user themselves.
     */

    // public function updateOwnProfile(User $user, array $data): User
    // {
    //     return DB::transaction(function () use ($user, $data) {

    //         $allowedFields = [
    //             'avatar',
    //             'first_name',
    //             'last_name',
    //             'phone_number',
    //             'password',
    //         ];

    //         $data = array_intersect_key(
    //             $data,
    //             array_flip($allowedFields)
    //         );

    //         $user->fill($data);

    //         $changedFields = array_diff(
    //             array_keys($user->getDirty()),
    //             ['password']
    //         );

    //         $passwordChanged = $user->isDirty('password');

    //         $user->save();

    //         if ($user->wasChanged()) {
    //             activity()
    //                 ->causedBy(auth()->user())
    //                 ->performedOn($user)
    //                 ->withProperties([
    //                     'changed_fields' => array_values($changedFields),
    //                     'password_changed' => $passwordChanged,
    //                 ])
    //                 ->log('Updated own profile');
    //         }

    //         return $user->load('roles');
    //     });
    // }
    public function updateOwnProfile(User $user, array $data): User
    {
        $allowedFields = [
            'avatar',
            'first_name',
            'last_name',
            'phone_number',
            'password',
        ];

        // Only the owner can update their own email.
        if ($user->hasRole('owner')) {
            $allowedFields[] = 'email';
        }

        return $this->updateUserData(
            $user,
            $data,
            $allowedFields,
            'Updated own profile'
        );
    }
    /**
     * Activate or deactivate a user account.
     */
    public function toggleActivationStatus(User $user): User
    {
        return DB::transaction(function () use ($user) {

            $user->is_active = !$user->is_active;

            $user->save();

            activity()
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->withProperties([
                    'is_active' => $user->is_active,
                ])
                ->log(
                    $user->is_active
                        ? 'Activated user account'
                        : 'Deactivated user account'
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
            activity()
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->withProperties([
                    'old_role' => $oldRole,
                    'new_role' => $newRole,
                ])
                ->log('Changed user role');

            return $user->load('roles');
        });
    }


    /**
     * Soft delete a user account.
     */
    public function deleteUser(User $user): bool
    {
        return DB::transaction(function () use ($user) {

            activity()
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->log('Moved user account to trash');

            return $user->delete();
        });
    }

    /**
     * Restore a soft-deleted user account.
     */
    public function restoreUser(int $id): User
    {
        return DB::transaction(function () use ($id) {

            $user = User::onlyTrashed()->findOrFail($id);

            $user->restore();

            activity()
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->log('Restored user account');

            return $user->load('roles');
        });
    }

    /**
     * Permanently delete a user account.
     */
    public function forceDeleteUser(int $id): bool
    {
        return DB::transaction(function () use ($id) {

            $user = User::onlyTrashed()->findOrFail($id);

            activity()
                ->causedBy(auth()->user())
                ->performedOn($user)
                ->withProperties([
                    'email' => $user->email,
                ])
                ->log('Permanently deleted user account');

            return (bool) $user->forceDelete();
        });
    }
}
