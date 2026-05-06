# Sistema de Autorização — Laravel Permission

> Última atualização: 31/03/2026

Este projeto implementa autorização com `spatie/laravel-permission v6.21.0` integrado ao sistema de multitenancy single-database.

## Configuração

### Pacote
- `spatie/laravel-permission v6.21.0`
- Config: `config/permission.php`
- Tabelas: `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions`

### Model User
- Trait `HasRoles` no modelo `App\Models\User`
- Trait `BelongsToTenant` para isolamento por tenant
- Integração completa roles + permissions + multitenancy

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
O `super-admin` bypassa TODAS as verificações de permissão automaticamente.

---

## Roles (5)

| Role | Descrição | Permissions |
|------|-----------|-------------|
| `super-admin` | Dono do SaaS (Preâmbulo) | TODAS (via Gate::before bypass) |
| `admin` | Administrador do tenant cliente | Todas exceto `manage-tenants` |
| `supervisor` | Supervisor de operações | view-contracts, edit-contracts, create-contracts, view-reports |
| `operador` | Operador de contact center | view-contracts, edit-contracts, create-contracts |
| `viewer` | Apenas visualização | view-contracts |

### Diferença super-admin vs admin
- **super-admin**: Equipe interna da Preâmbulo. Vê seção "SaaS" no sidebar (Painel SaaS + Tenants). Pode gerenciar todos os tenants.
- **admin**: Administrador de uma empresa cliente. Vê seção "Administração" (Usuários). NÃO vê nem acessa gestão de tenants (`/admin/*` retorna 403).

## Permissions (8)

| Permission | Descrição | Roles que possuem |
|------------|-----------|-------------------|
| `view-contracts` | Visualizar contratos | super-admin, admin, supervisor, operador, viewer |
| `edit-contracts` | Editar contratos | super-admin, admin, supervisor, operador |
| `create-contracts` | Criar contratos | super-admin, admin, supervisor, operador |
| `delete-contracts` | Excluir contratos | super-admin, admin |
| `view-admin` | Acessar área administrativa | super-admin, admin |
| `manage-users` | Gerenciar usuários | super-admin, admin |
| `view-reports` | Visualizar relatórios | super-admin, admin, supervisor |
| `manage-tenants` | Gerenciar tenants (SaaS) | super-admin |

---

## Proteção de Rotas

### Rotas Admin SaaS (super-admin only)
```php
Route::prefix('admin')->name('admin.')->middleware('permission:manage-tenants')->group(function () {
    Route::get('dashboard', [AdminDashboardController::class, '__invoke'])->name('dashboard');
    Route::resource('tenants', TenantController::class)->except(['show']);
});
```

### Rotas por Módulo
```php
Route::middleware('module:financeiro')->group(function () { /* rotas financeiro */ });
Route::middleware('module:layouts')->group(function () { /* rotas layouts */ });
Route::middleware('module:distribuicao')->group(function () { /* rotas distribuição */ });
Route::middleware('module:relatorios')->group(function () { /* rotas relatórios */ });
```

---

## Sidebar (AuthenticatedLayout.vue)

```javascript
const hasRole = (role) => user.value?.roles?.includes(role);
const hasPermission = (perm) => user.value?.permissions?.includes(perm);
const hasModule = (mod) => tenant.value?.modules?.[mod] === true;
```

| Seção | Condição | Itens |
|-------|----------|-------|
| Operação | sempre | Dashboard, Contratos, Clientes, Carteiras |
| Layouts | `hasModule('layouts')` | Mapeamentos, Importações |
| Filas | `hasModule('distribuicao')` | Filas |
| Atendimento | `hasModule('distribuicao')` | Painel Operador |
| Relatórios | `hasModule('relatorios')` | Relatórios |
| Administração | `hasRole('admin') \|\| hasRole('super-admin')` | Usuários |
| SaaS | `hasPermission('manage-tenants')` | Painel SaaS, Tenants |

---

## Seeder (RolesAndPermissionsSeeder)

Idempotente — pode rodar múltiplas vezes sem duplicar dados.

```bash
./vendor/bin/sail artisan db:seed --class=RolesAndPermissionsSeeder
```

## Credenciais de Desenvolvimento

| Usuário | Email | Role | Tenant |
|---------|-------|------|--------|
| Admin Preâmbulo | `admin@preambulo.com.br` | super-admin | Preâmbulo Cobranças |
| Operador Preâmbulo | `operador@preambulo.com.br` | operador | Preâmbulo Cobranças |
| Supervisor Preâmbulo | `supervisor@preambulo.com.br` | supervisor | Preâmbulo Cobranças |
| Admin ABC | `admin@empresa-abc.com.br` | admin | Empresa ABC Cobranças |
| Operador ABC | `operador@empresa-abc.com.br` | operador | Empresa ABC Cobranças |

Senha de todos: `password`

## Comandos Úteis

```bash
# Setup completo (primeira vez ou reset)
./vendor/bin/sail artisan migrate:fresh --seed

# Apenas re-seeder roles/permissions
./vendor/bin/sail artisan db:seed --class=RolesAndPermissionsSeeder

# Limpar cache de permissions
./vendor/bin/sail artisan permission:cache-reset

# Verificar via Tinker
./vendor/bin/sail artisan tinker
>>> \Spatie\Permission\Models\Role::with('permissions')->get()
>>> \App\Models\User::find(1)->getRoleNames()
```

## Integração com Multitenancy

- Roles e Permissions são **globais** (não isoladas por tenant)
- Atribuições de role ao usuário são globais (um user tem a mesma role em qualquer contexto)
- Cada user pertence a um tenant via `tenant_id`
- `TenantScope` isola dados de negócio; roles/permissions não precisam de isolamento

## Testes

Testes relevantes em `tests/Feature/TenantTest.php`:
- `test_regular_admin_cannot_access_tenant_management` — verifica que admin de tenant recebe 403
- `test_admin_dashboard_displays_for_super_admin` — verifica acesso do super-admin ao painel SaaS
- `test_regular_admin_cannot_access_admin_dashboard` — verifica bloqueio do admin de tenant
