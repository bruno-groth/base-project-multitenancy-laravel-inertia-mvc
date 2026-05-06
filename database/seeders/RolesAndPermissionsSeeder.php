<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesAndPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Define your application's roles and permissions here.
     * The super-admin role is created by default and bypasses all permission checks.
     *
     * Example permissions and roles are provided as a starting point — customize as needed.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─────────────────────────────────────────────────────────────────
        // Define your permissions here.
        // Example:
        // ─────────────────────────────────────────────────────────────────
        $permissions = [
            // 'view-posts'   => 'View posts',
            // 'edit-posts'   => 'Edit posts',
            // 'delete-posts' => 'Delete posts',
            // 'manage-users' => 'Manage users',
        ];

        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(['name' => $name]);
        }

        // ─────────────────────────────────────────────────────────────────
        // Define your roles here.
        // super-admin is required and bypasses all permission checks.
        // ─────────────────────────────────────────────────────────────────
        $roles = [
            'super-admin' => 'SaaS owner — bypasses all permission checks',
            // 'admin'  => 'Tenant administrator',
            // 'member' => 'Regular member',
        ];

        foreach ($roles as $name => $description) {
            Role::firstOrCreate(['name' => $name]);
        }

        // ─────────────────────────────────────────────────────────────────
        // Assign permissions to roles here.
        // super-admin gets all permissions automatically via Gate::before.
        // ─────────────────────────────────────────────────────────────────

        // $admin = Role::findByName('admin');
        // $admin->syncPermissions(['view-posts', 'edit-posts', 'delete-posts', 'manage-users']);

        // $member = Role::findByName('member');
        // $member->syncPermissions(['view-posts', 'edit-posts']);
    }
}
