<?php

namespace Tests\Unit\Models;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_modules_are_cast_to_array()
    {
        $tenant = Tenant::factory()->create([
            'modules' => ['max_users' => 10],
        ]);

        $this->assertIsArray($tenant->modules);
        $this->assertEquals(10, $tenant->modules['max_users']);
    }

    public function test_has_module_works()
    {
        $tenant = Tenant::factory()->create([
            'modules' => ['api_access' => true, 'custom_branding' => false],
        ]);

        $this->assertTrue($tenant->hasModule('api_access'));
        $this->assertFalse($tenant->hasModule('custom_branding'));
    }

    public function test_is_operational_checks_active_and_not_expired()
    {
        $active = Tenant::factory()->create(['is_active' => true]);
        $inactive = Tenant::factory()->inactive()->create();
        $expired = Tenant::factory()->expired()->create(['is_active' => true]);

        $this->assertTrue($active->isOperational());
        $this->assertFalse($inactive->isOperational());
        $this->assertFalse($expired->isOperational());
    }
}
