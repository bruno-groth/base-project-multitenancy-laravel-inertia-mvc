<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class SetupRolesAndPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'auth:setup {--force : Force recreation of roles and permissions}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Setup basic roles and permissions for the authorization system';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔐 Setting up Authorization System...');

        // Verificar se já foi configurado
        if (!$this->option('force') && $this->isAlreadySetup()) {
            $this->warn('⚠️  Authorization system already configured!');
            $this->line('');
            $this->line('Current roles: ' . Role::pluck('name')->join(', '));
            $this->line('Current permissions: ' . Permission::pluck('name')->join(', '));
            $this->line('');
            $this->line('Use --force to recreate all roles and permissions');
            return 0;
        }

        if ($this->option('force')) {
            $this->warn('🔄 Force mode: Recreating all roles and permissions...');
            $this->resetSystem();
        }

        $this->createPermissions();
        $this->createRoles();
        $this->assignPermissionsToRoles();

        $this->info('✅ Authorization system configured successfully!');
        $this->displaySummary();

        return 0;
    }

    private function isAlreadySetup(): bool
    {
        return Role::exists() && Permission::exists();
    }

    private function resetSystem(): void
    {
        $this->line('🗑️  Removing existing roles and permissions...');
        
        // Remove all role assignments (use delete instead of truncate due to foreign keys)
        DB::table('model_has_roles')->delete();
        DB::table('model_has_permissions')->delete();
        DB::table('role_has_permissions')->delete();
        
        // Remove roles and permissions
        Role::query()->delete();
        Permission::query()->delete();
        
        // Clear cache
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }

    private function createPermissions(): void
    {
        $this->info('📋 Creating permissions...');

        $permissions = [
            'view-contracts' => 'Visualizar contratos',
            'edit-contracts' => 'Editar contratos',
            'create-contracts' => 'Criar contratos',
            'delete-contracts' => 'Excluir contratos',
            'view-admin' => 'Acessar área administrativa',
            'manage-users' => 'Gerenciar usuários',
            'view-reports' => 'Visualizar relatórios',
        ];

        foreach ($permissions as $name => $description) {
            Permission::firstOrCreate(
                ['name' => $name]
            );
            $this->line("  ✅ {$name}");
        }
    }

    private function createRoles(): void
    {
        $this->info('👥 Creating roles...');

        $roles = [
            'admin' => 'Administrador do sistema',
            'supervisor' => 'Supervisor com acesso a contratos e relatórios',
            'operador' => 'Operador com acesso básico',
            'viewer' => 'Apenas visualização',
        ];

        foreach ($roles as $name => $description) {
            Role::firstOrCreate(
                ['name' => $name]
            );
            $this->line("  ✅ {$name}");
        }
    }

    private function assignPermissionsToRoles(): void
    {
        $this->info('🔗 Assigning permissions to roles...');

        // Admin - todas as permissões
        $admin = Role::findByName('admin');
        $admin->syncPermissions(Permission::all());
        $this->line('  ✅ admin: all permissions');

        // Supervisor - gerenciamento de contratos e relatórios
        $supervisor = Role::findByName('supervisor');
        $supervisor->syncPermissions([
            'view-contracts',
            'edit-contracts',
            'create-contracts',
            'view-reports',
        ]);
        $this->line('  ✅ supervisor: contracts + reports');

        // Operador - criar e editar contratos
        $operador = Role::findByName('operador');
        $operador->syncPermissions([
            'view-contracts',
            'edit-contracts',
            'create-contracts',
        ]);
        $this->line('  ✅ operador: contracts management');

        // Viewer - apenas visualização
        $viewer = Role::findByName('viewer');
        $viewer->syncPermissions([
            'view-contracts',
        ]);
        $this->line('  ✅ viewer: read only');
    }

    private function displaySummary(): void
    {
        $this->line('');
        $this->line('� <fg=yellow>Summary:</fg=yellow>');
        $this->line('');
        
        $this->table(
            ['Role', 'Permissions'],
            Role::with('permissions')->get()->map(function ($role) {
                return [
                    $role->name,
                    $role->permissions->pluck('name')->join(', ')
                ];
            })->toArray()
        );

        $this->line('');
        $this->line('<fg=green>Next steps:</fg=green>');
        $this->line('1. Assign roles to users: <fg=cyan>$user->assignRole(\'admin\')</fg=cyan>');
        $this->line('2. Check permissions in routes: <fg=cyan>middleware([\'permission:view-contracts\'])</fg=cyan>');
        $this->line('3. Use in Blade: <fg=cyan>@can(\'edit-contracts\')</fg=cyan>');
        $this->line('4. Test the system: <fg=cyan>./vendor/bin/sail artisan auth:test</fg=cyan>');
    }
}
