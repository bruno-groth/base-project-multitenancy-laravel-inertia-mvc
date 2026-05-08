# Authorization Setup — Laravel Permission

This project implements authorization with `spatie/laravel-permission v6.21.0` integrated with the single-database multitenancy system.

## Configuration

### Package
- `spatie/laravel-permission v6.21.0`
- Config: `config/permission.php`
- Tables: `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`

### User Model
- Trait `HasRoles` on `App\Models\User`
- Trait `BelongsToTenant` for tenant isolation
- Full roles + permissions + multitenancy integration

### Middleware (bootstrap/app.php)
```php
'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
'module' => \App\Http\Middleware\EnsureModuleEnabled::class,
```

### Gate::before (AppServiceProvider)
```php
Gate::before(function ($user, $ability) {
    return $user->hasRole('super-admin') ? true : null;
});
```
`super-admin` bypasses ALL permission checks automatically.

---

## Roles

| Role | Description | Notes |
|------|-------------|-------|
| `super-admin` | SaaS owner | ALL permissions (via Gate::before bypass) |
| `admin` | Tenant administrator | All except `manage-tenants` |
| `member` | Regular member | Define as needed |
| `viewer` | Read-only access | Define as needed |

### super-admin vs admin
- **super-admin**: Platform owner. Can see the SaaS Admin section (Dashboard + Tenants). Can manage all tenants.
- **admin**: A tenant's own administrator. Can see the Administration section (Users). Cannot access `/admin/*` (returns 403).

> Customize roles in `database/seeders/RolesAndPermissionsSeeder.php`

## Permissions

Define your permissions in `RolesAndPermissionsSeeder`. Built-in permissions required by this base:

| Permission | Description |
|------------|-------------|
| `manage-users` | Manage workspace users |
| `manage-tenants` | Manage tenants (SaaS Admin — super-admin only) |

> Add domain-specific permissions as your application grows.

---

## Route Protection

### SaaS Admin routes (super-admin only)
```php
Route::prefix('admin')->name('admin.')->middleware('permission:manage-tenants')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, '__invoke'])->name('dashboard');
    Route::resource('tenants', TenantController::class)->except(['show']);
});
```

### Module-gated routes
```php
Route::middleware('module:analytics')->group(function () { /* analytics routes */ });
Route::middleware('module:advanced_features')->group(function () { /* advanced routes */ });
```

---

## Sidebar (AuthenticatedLayout.vue)

```javascript
const hasRole = (role) => user.value?.roles?.includes(role);
const hasPermission = (perm) => user.value?.permissions?.includes(perm);
const hasModule = (mod) => tenant.value?.modules?.[mod] === true;
```

| Section | Condition | Items |
|---------|-----------|-------|
| Main | always | Dashboard |
| Administration | `hasRole('admin') \|\| hasRole('super-admin')` | Users |
| SaaS | `hasPermission('manage-tenants')` | SaaS Dashboard, Tenants |

---

## Seeder (RolesAndPermissionsSeeder)

Idempotent — safe to run multiple times.

```bash
./vendor/bin/sail artisan db:seed --class=RolesAndPermissionsSeeder
```

## Development Credentials

| User | Email | Role | Tenant |
|------|-------|------|--------|
| Super Admin | `admin@demo.com` | super-admin | Demo Company |
| Demo User | `user@demo.com` | — | Demo Company |

Password for all: `password`

## Useful Commands

```bash
# Full setup (first run or reset)
./vendor/bin/sail artisan migrate:fresh --seed

# Re-seed roles/permissions only
./vendor/bin/sail artisan db:seed --class=RolesAndPermissionsSeeder

# Clear permissions cache
./vendor/bin/sail artisan permission:cache-reset

# Inspect via Tinker
./vendor/bin/sail artisan tinker
>>> \Spatie\Permission\Models\Role::with('permissions')->get()
>>> \App\Models\User::find(1)->getRoleNames()
```

## Multitenancy Integration

- Roles and Permissions are **global** (not tenant-scoped)
- Role assignments are global — a user has the same role in any tenant context
- Each user belongs to a tenant via `tenant_id`
- `TenantScope` isolates business data; roles/permissions do not need isolation

## Tests

Relevant tests in `tests/Feature/TenantTest.php`:
- `test_regular_admin_cannot_access_tenant_management` — verifies that a tenant admin gets 403
- `test_admin_dashboard_displays_for_super_admin` — verifies super-admin access to the SaaS panel
- `test_regular_admin_cannot_access_admin_dashboard` — verifies tenant admin is blocked
