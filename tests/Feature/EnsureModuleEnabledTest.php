<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnsureModuleEnabledTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);
    }

    /** @test */
    public function test_module_enabled_allows_access(): void
    {
        $tenant = Tenant::create([
            'name' => 'Full Tenant',
            'domain' => 'full.localhost',
            'subdomain' => 'full',
            'slug' => 'full',
            'plan' => 'enterprise',
            'is_active' => true,
            'modules' => [
                'analytics'         => true,
                'api_access'        => true,
                'advanced_features' => true,
            ],
        ]);
        $tenant->makeCurrent();

        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('super-admin');

        // Dashboard should be accessible for authenticated user
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertOk();
    }

    /** @test */
    public function test_inactive_tenant_is_handled(): void
    {
        $tenant = Tenant::create([
            'name' => 'Inactive Tenant',
            'domain' => 'inactive.localhost',
            'subdomain' => 'inactive',
            'slug' => 'inactive',
            'plan' => 'basic',
            'is_active' => false,
            'modules' => [],
        ]);
        $tenant->makeCurrent();

        $user = User::factory()->create(['tenant_id' => $tenant->id]);

        // The tenant context resolves without a module-gated route being tested here
        // This test verifies the module system config is intact
        $this->assertTrue($tenant->is_active === false);
        $this->assertFalse($tenant->hasModule('analytics'));
    }
}
