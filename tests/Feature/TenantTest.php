<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    private Tenant $tenant;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();

        $this->tenant = Tenant::create([
            'name' => 'Admin Tenant',
            'domain' => 'admin.localhost',
            'subdomain' => 'admin',
            'slug' => 'admin-tenant',
            'plan' => 'enterprise',
            'is_active' => true,
        ]);
        $this->tenant->makeCurrent();

        $this->artisan('db:seed', ['--class' => 'Database\\Seeders\\RolesAndPermissionsSeeder']);

        $this->admin = User::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);
        $this->admin->assignRole('super-admin');
    }

    public function test_tenants_index_page_is_displayed(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/tenants');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page->component('Admin/Tenants/Index'));
    }

    public function test_tenants_create_page_is_displayed(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/tenants/create');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Tenants/Create')
            ->has('plans')
        );
    }

    public function test_tenant_can_be_created(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/tenants', [
            'name' => 'Novo Tenant',
            'domain' => 'novo.localhost',
            'subdomain' => 'novo',
            'slug' => 'novo-tenant',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tenants', [
            'name' => 'Novo Tenant',
            'domain' => 'novo.localhost',
            'slug' => 'novo-tenant',
            'plan' => 'basic',
        ]);
    }

    public function test_tenant_gets_default_modules_based_on_plan(): void
    {
        $this->actingAs($this->admin)->post('/admin/tenants', [
            'name' => 'Pro Tenant',
            'domain' => 'pro.localhost',
            'subdomain' => 'pro',
            'slug' => 'pro-tenant',
            'plan' => 'professional',
            'is_active' => true,
        ]);

        $tenant = Tenant::where('slug', 'pro-tenant')->first();
        $this->assertNotNull($tenant);

        $modules = $tenant->modules;
        $this->assertEquals(
            Tenant::DEFAULT_MODULES['professional']['max_users'],
            $modules['max_users']
        );
    }

    public function test_tenant_can_be_updated(): void
    {
        $tenant = Tenant::create([
            'name' => 'Tenant Original',
            'domain' => 'original.localhost',
            'subdomain' => 'original',
            'slug' => 'original-tenant',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->put("/admin/tenants/{$tenant->slug}", [
            'name' => 'Tenant Atualizado',
            'domain' => 'original.localhost',
            'subdomain' => 'original',
            'slug' => 'original-tenant',
            'plan' => 'professional',
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'name' => 'Tenant Atualizado',
            'plan' => 'professional',
        ]);
    }

    public function test_tenant_without_users_can_be_deleted(): void
    {
        $tenant = Tenant::create([
            'name' => 'Deletável',
            'domain' => 'delete.localhost',
            'subdomain' => 'delete',
            'slug' => 'delete-tenant',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->delete("/admin/tenants/{$tenant->slug}");

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseMissing('tenants', ['id' => $tenant->id]);
    }

    public function test_tenant_with_users_cannot_be_deleted(): void
    {
        $tenant = Tenant::create([
            'name' => 'Com Usuários',
            'domain' => 'comusuarios.localhost',
            'subdomain' => 'comusuarios',
            'slug' => 'com-usuarios',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        User::factory()->create(['tenant_id' => $tenant->id]);

        $response = $this->actingAs($this->admin)->delete("/admin/tenants/{$tenant->slug}");

        $response->assertRedirect(route('admin.tenants.index'));
        $response->assertSessionHas('error');

        $this->assertDatabaseHas('tenants', ['id' => $tenant->id]);
    }

    public function test_domain_must_be_unique(): void
    {
        Tenant::create([
            'name' => 'Existente',
            'domain' => 'existente.localhost',
            'subdomain' => 'existente',
            'slug' => 'existente',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        $response = $this->actingAs($this->admin)->post('/admin/tenants', [
            'name' => 'Novo',
            'domain' => 'existente.localhost',
            'subdomain' => 'novosub',
            'slug' => 'novo',
            'plan' => 'basic',
            'is_active' => true,
        ]);

        $response->assertSessionHasErrors('domain');
    }

    public function test_unauthenticated_users_cannot_access_tenants(): void
    {
        $response = $this->get('/admin/tenants');
        $response->assertRedirect('/login');
    }

    public function test_regular_admin_cannot_access_tenant_management(): void
    {
        $regularAdmin = User::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);
        $regularAdmin->assignRole('admin');

        $response = $this->actingAs($regularAdmin)->get('/admin/tenants');
        $response->assertForbidden();
    }

    public function test_admin_dashboard_displays_for_super_admin(): void
    {
        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertOk();
        $response->assertInertia(fn ($page) => $page
            ->component('Admin/Dashboard')
            ->has('stats')
            ->has('tenants')
            ->has('planDistribution')
        );
    }

    public function test_regular_admin_cannot_access_admin_dashboard(): void
    {
        $regularAdmin = User::factory()->create([
            'tenant_id' => $this->tenant->id,
        ]);
        $regularAdmin->assignRole('admin');

        $response = $this->actingAs($regularAdmin)->get('/admin/dashboard');
        $response->assertForbidden();
    }
}
