<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Console\Command;

class TestMultitenancyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'multitenancy:test';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test multitenancy setup by creating tenants and users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Testing Multitenancy Setup...');
        
        // Create two test tenants
        $tenant1 = Tenant::create([
            'name' => 'Empresa A',
            'domain' => 'empresa-a.localhost',
            'slug' => 'empresa-a'
        ]);
        
        $tenant2 = Tenant::create([
            'name' => 'Empresa B', 
            'domain' => 'empresa-b.localhost',
            'slug' => 'empresa-b'
        ]);
        
        $this->info("Created tenants: {$tenant1->name} and {$tenant2->name}");
        
        // Test creating users for each tenant
        $tenant1->makeCurrent();
        $user1 = User::create([
            'name' => 'User from Empresa A',
            'email' => 'user1@empresa-a.com',
            'password' => bcrypt('password')
        ]);
        
        $tenant2->makeCurrent();
        $user2 = User::create([
            'name' => 'User from Empresa B',
            'email' => 'user2@empresa-b.com', 
            'password' => bcrypt('password')
        ]);
        
        $this->info("Created users: {$user1->name} and {$user2->name}");
        
        // Test tenant isolation
        $tenant1->makeCurrent();
        $tenant1Users = User::all();
        $this->info("Users for Tenant 1 ({$tenant1->name}): " . $tenant1Users->count());
        
        $tenant2->makeCurrent();
        $tenant2Users = User::all();
        $this->info("Users for Tenant 2 ({$tenant2->name}): " . $tenant2Users->count());
        
        // Test without tenant scope
        $allUsers = User::withoutTenant()->get();
        $this->info("Total users (without tenant scope): " . $allUsers->count());
        
        $this->info('✅ Multitenancy test completed successfully!');
        
        return 0;
    }
}
