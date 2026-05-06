<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Console\Command;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TestAuthorizationSystem extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test the authorization system with roles and permissions';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🧪 Testing Authorization System...');

        // Create test tenant if not exists
        $tenant = Tenant::firstOrCreate([
            'slug' => 'test-empresa'
        ], [
            'name' => 'Test Empresa',
            'domain' => 'test.localhost',
        ]);

        $tenant->makeCurrent();
        $this->info("Using tenant: {$tenant->name}");

        // Create test users for each role
        $testUsers = [
            'admin' => [
                'name' => 'Admin User',
                'email' => 'admin@test.com',
                'role' => 'admin'
            ],
            'supervisor' => [
                'name' => 'Supervisor User', 
                'email' => 'supervisor@test.com',
                'role' => 'supervisor'
            ],
            'operador' => [
                'name' => 'Operador User',
                'email' => 'operador@test.com', 
                'role' => 'operador'
            ]
        ];

        foreach ($testUsers as $key => $userData) {
            $user = User::firstOrCreate([
                'email' => $userData['email']
            ], [
                'name' => $userData['name'],
                'password' => bcrypt('password'),
            ]);

            $user->assignRole($userData['role']);
            $this->info("✅ Created user: {$user->name} with role: {$userData['role']}");
        }

        $this->newLine();
        $this->info('🔐 Testing Permissions:');

        // Test permissions for each user
        foreach ($testUsers as $key => $userData) {
            $user = User::where('email', $userData['email'])->first();
            $this->info("\n--- Testing user: {$user->name} ---");
            
            // Test specific permissions
            $permissions = ['view-contracts', 'edit-contracts', 'view-admin'];
            
            foreach ($permissions as $permission) {
                $hasPermission = $user->can($permission);
                $status = $hasPermission ? '✅' : '❌';
                $this->info("{$status} {$permission}: " . ($hasPermission ? 'ALLOWED' : 'DENIED'));
            }

            // Show user roles
            $roles = $user->getRoleNames()->toArray();
            $this->info("👤 Roles: " . implode(', ', $roles));
        }

        $this->newLine();
        $this->info('📊 System Summary:');
        $this->info('Total Roles: ' . Role::count());
        $this->info('Total Permissions: ' . Permission::count());
        $this->info('Total Users with Roles: ' . User::role(['admin', 'supervisor', 'operador'])->count());

        $this->newLine();
        $this->info('✅ Authorization system test completed!');

        return 0;
    }
}
