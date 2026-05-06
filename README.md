# Base Multitenancy — Laravel + Inertia + Vue 3

A production-ready starter template for building SaaS applications with single-database multitenancy.

## Stack

| Layer | Technology |
|-------|-----------|
| Backend | Laravel 11 (PHP 8.4) + Sail (Docker) |
| Frontend | Vue 3 (Composition API) + Inertia.js + Tailwind CSS |
| Database | MySQL 8.0 (single-database, `tenant_id`) |
| Auth | Laravel Breeze (email/password) |
| Roles & Permissions | Spatie Laravel Permission |
| Multitenancy | Spatie Laravel Multitenancy |
| Queues | Redis + Laravel Horizon |
| Testing | PHPUnit |

## What's Included

- **Multitenancy**: Every business model has `tenant_id` enforced via `BelongsToTenant` trait and `TenantScope` global scope. Tenant resolved from domain/subdomain/session.
- **Auth**: Registration, login, password reset (Laravel Breeze + Inertia).
- **Roles & Permissions**: `super-admin` role pre-seeded, bypasses all permission checks. Ready to add more roles via `RolesAndPermissionsSeeder`.
- **Module System**: Tenants can enable/disable feature modules (`analytics`, `api_access`, `advanced_features`). Extend in `Tenant::FEATURE_MODULES`.
- **Example Resource**: `Post` model with full CRUD (model, migration, policy, form requests, controller, 4 Vue pages).
- **Admin Panel**: SaaS admin area for managing tenants (create, edit, delete, toggle modules). Restricted to `super-admin`.
- **User Management**: Per-tenant user management with role assignment.
- **Queues & Horizon**: Redis-backed job queues with Horizon dashboard at `/horizon`.
- **Design System**: Tailwind-based with consistent color palette and component library in `Components/UI/`.

## Quick Start

```bash
cp .env.example .env

./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail npm install && ./vendor/bin/sail npm run dev
```

Default credentials (from `DatabaseSeeder`):
- **Super Admin**: `admin@demo.com` / `password`
- **Regular User**: `user@demo.com` / `password`
- **Tenant**: `demo.localhost` (add to `/etc/hosts`: `127.0.0.1 demo.localhost`)

## Adding a New Tenant-Scoped Model

1. Create migration with `tenant_id` column:
```php
$table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
```

2. Add `BelongsToTenant` trait to the model:
```php
use App\Models\Concerns\BelongsToTenant;

class MyModel extends Model
{
    use HasFactory, BelongsToTenant;
}
```

See `docs/MULTITENANCY_QUICK_START.md` for full details.

## Adding Roles & Permissions

Edit `database/seeders/RolesAndPermissionsSeeder.php`:

```php
Permission::firstOrCreate(['name' => 'manage-posts']);
$adminRole = Role::firstOrCreate(['name' => 'admin']);
$adminRole->givePermissionTo('manage-posts');
```

Then assign in seeders or at runtime:
```php
$user->assignRole('admin');
```

## Adding Feature Modules

In `app/Models/Tenant.php`, add to `FEATURE_MODULES`:
```php
const FEATURE_MODULES = [
    'my_module' => 'My Module Label',
    // ...
];
```

Gate routes with the `module` middleware:
```php
Route::middleware(['module:my_module'])->group(function () {
    Route::resource('my-resource', MyResourceController::class);
});
```

## Running Tests

```bash
./vendor/bin/sail artisan test
```

## Horizon (Queue Dashboard)

```bash
./vendor/bin/sail artisan horizon
```

Access at `http://localhost/horizon` (super-admin only).

## Docs

- `docs/MULTITENANCY_QUICK_START.md` — How to add tenant-scoped models
- `docs/MULTITENANCY_SINGLE_DATABASE_SETUP.md` — Full multitenancy setup details
- `AUTHORIZATION_SETUP.md` — Roles, permissions, and middleware
- `REDIS_HORIZON_SETUP.md` — Queue and Horizon configuration
- `design-system.MD` — Colors, fonts, and component guidelines
