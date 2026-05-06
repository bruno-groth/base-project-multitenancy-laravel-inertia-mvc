<?php

namespace Tests\Feature\Models;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_has_many_users()
    {
        $tenant = Tenant::factory()->create();
        $tenant->makeCurrent();

        User::factory()->count(3)->create();

        $this->assertCount(3, $tenant->users);
    }

    public function test_users_are_isolated_by_tenant()
    {
        $tenant1 = Tenant::factory()->create();
        $tenant2 = Tenant::factory()->create();

        $tenant1->makeCurrent();
        $user1 = User::factory()->create();

        $tenant2->makeCurrent();
        $user2 = User::factory()->create();

        $this->assertEquals($tenant1->id, $user1->tenant_id);
        $this->assertEquals($tenant2->id, $user2->tenant_id);
        $this->assertNotEquals($user1->tenant_id, $user2->tenant_id);
    }
}
