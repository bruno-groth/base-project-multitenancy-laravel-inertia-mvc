<?php

namespace App\Policies;

use App\Models\User;

/**
 * Policy for User management.
 *
 * Only users with 'manage-users' permission can manage other users.
 * Ensures tenant isolation via the BelongsToTenant trait on User model.
 */
class UserPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('manage-users');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return $user->tenant_id === $model->tenant_id
            && $user->hasPermissionTo('manage-users');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage-users');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->tenant_id === $model->tenant_id
            && $user->hasPermissionTo('manage-users');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        // Cannot delete yourself
        if ($user->id === $model->id) {
            return false;
        }

        return $user->tenant_id === $model->tenant_id
            && $user->hasPermissionTo('manage-users');
    }
}
