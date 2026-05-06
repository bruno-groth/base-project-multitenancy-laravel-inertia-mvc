<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->tenant = Tenant::create([
            'name' => 'Test Tenant',
            'domain' => 'test.localhost',
            'subdomain' => 'test',
            'slug' => 'test',
            'plan' => 'enterprise',
            'is_active' => true,
        ]);
        $this->tenant->makeCurrent();

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);

        $this->admin = User::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);
        $this->admin->assignRole('admin');
    }

    public function test_users_index_page_is_displayed(): void
    {
        $response = $this->actingAs($this->admin)->get('/users');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Users/Index'));
    }

    public function test_users_can_be_created(): void
    {
        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Novo Operador',
            'email' => 'novo@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'operador',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'name' => 'Novo Operador',
            'email' => 'novo@test.com',
            'tenant_id' => $this->tenant->id,
        ]);

        $newUser = User::where('email', 'novo@test.com')->first();
        $this->assertTrue($newUser->hasRole('operador'));
    }

    public function test_users_can_be_updated(): void
    {
        $user = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $user->assignRole('operador');

        $response = $this->actingAs($this->admin)->put("/users/{$user->id}", [
            'name' => 'Nome Atualizado',
            'email' => $user->email,
            'role' => 'supervisor',
        ]);

        $response->assertRedirect('/users');
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nome Atualizado',
        ]);

        $user->refresh();
        $this->assertTrue($user->hasRole('supervisor'));
    }

    public function test_user_password_can_be_changed(): void
    {
        $user = User::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)->put("/users/{$user->id}", [
            'name' => $user->name,
            'email' => $user->email,
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);

        $response->assertRedirect('/users');
        $user->refresh();
        $this->assertTrue(Hash::check('newpassword123', $user->password));
    }

    public function test_users_can_be_deleted(): void
    {
        $user = User::factory()->create(['tenant_id' => $this->tenant->id]);

        $response = $this->actingAs($this->admin)->delete("/users/{$user->id}");

        $response->assertRedirect('/users');
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }

    public function test_cannot_delete_self(): void
    {
        $response = $this->actingAs($this->admin)->delete("/users/{$this->admin->id}");

        $response->assertRedirect('/users');
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_user_email_must_be_unique(): void
    {
        User::factory()->create([
            'tenant_id' => $this->tenant->id,
            'email' => 'duplicate@test.com',
        ]);

        $response = $this->actingAs($this->admin)->post('/users', [
            'name' => 'Another User',
            'email' => 'duplicate@test.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    public function test_user_tenant_isolation(): void
    {
        $otherTenant = Tenant::create([
            'name' => 'Other Tenant',
            'domain' => 'other.localhost',
            'subdomain' => 'other',
            'slug' => 'other',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        User::factory()->create(['tenant_id' => $otherTenant->id]);

        // Current tenant's admin should only see their own tenant's users
        $response = $this->actingAs($this->admin)->get('/users');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Users/Index')
            ->has('users.data', 1) // Only the admin himself
        );
    }

    public function test_unauthenticated_user_cannot_access_users(): void
    {
        $response = $this->get('/users');

        $response->assertRedirect('/login');
    }
}
