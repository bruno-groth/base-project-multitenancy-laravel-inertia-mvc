<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Create a default development tenant
        $tenant = Tenant::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name'           => 'Demo Company',
                'domain'         => 'demo.localhost',
                'subdomain'      => 'demo',
                'plan'           => 'enterprise',
                'is_active'      => true,
                'modules'        => Tenant::DEFAULT_MODULES['enterprise'],
            ]
        );

        $tenant->makeCurrent();

        // Create super-admin user (SaaS owner)
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name'      => 'Super Admin',
                'password'  => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $superAdmin->syncRoles(['super-admin']);

        // Create a regular user
        $user = User::firstOrCreate(
            ['email' => 'user@demo.com'],
            [
                'name'      => 'Demo User',
                'password'  => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );

        // Assign a role if you have one defined:
        // $user->syncRoles(['member']);
    }
}

