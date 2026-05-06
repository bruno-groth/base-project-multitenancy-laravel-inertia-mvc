<?php

namespace App\Policies;

use App\Models\Tenant;
use App\Models\User;

/**
 * Policy for Tenant management (Super Admin).
 *
 * Only users with 'view-admin' permission can manage tenants.
 */
class TenantPolicy
{
    /**
     * Determine whether the user can view any tenants.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view-admin');
    }

    /**
     * Determine whether the user can view the tenant.
     */
    public function view(User $user, Tenant $tenant): bool
    {
        return $user->hasPermissionTo('view-admin');
    }

    /**
     * Determine whether the user can create tenants.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('view-admin');
    }

    /**
     * Determine whether the user can update the tenant.
     */
    public function update(User $user, Tenant $tenant): bool
    {
        return $user->hasPermissionTo('view-admin');
    }

    /**
     * Determine whether the user can delete the tenant.
     */
    public function delete(User $user, Tenant $tenant): bool
    {
        return $user->hasPermissionTo('view-admin');
    }
}
