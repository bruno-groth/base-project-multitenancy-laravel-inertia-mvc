<?php

namespace Database\Seeders;

use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Create a default development tenant
        $tenant = Tenant::firstOrCreate(
            ['slug' => 'demo'],
            [
                'name'           => 'Demo Company',
                'domain'         => 'demo.localhost',
                'subdomain'      => 'demo',
                'plan'           => 'enterprise',
                'is_active'      => true,
                'modules'        => Tenant::DEFAULT_MODULES['enterprise'],
            ]
        );

        $tenant->makeCurrent();

        // Create super-admin user (SaaS owner)
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@demo.com'],
            [
                'name'      => 'Super Admin',
                'password'  => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $superAdmin->syncRoles(['super-admin']);

        // Create a regular user
        $user = User::firstOrCreate(
            ['email' => 'user@demo.com'],
            [
                'name'      => 'Demo User',
                'password'  => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );

        // Assign a role if you have one defined:
        // $user->syncRoles(['member']);
    }
}


class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolesAndPermissionsSeeder::class,
        ]);

        // Criar tenant de desenvolvimento
        $tenant = Tenant::firstOrCreate(
            ['slug' => 'preambulo'],
            [
                'name' => 'Preâmbulo Cobranças',
                'domain' => 'preambulo.localhost',
                'subdomain' => 'preambulo',
                'plan' => 'enterprise',
                'is_active' => true,
                'modules' => [
                    'max_users' => -1,
                    'max_contracts' => -1,
                    'support' => 'dedicated',
                    'custom_branding' => true,
                    'api_access' => true,
                    'financeiro' => true,
                    'layouts' => true,
                    'distribuicao' => true,
                    'relatorios' => true,
                ],
            ]
        );

        // Ensure existing tenant has all feature modules enabled
        $modules = $tenant->modules ?? [];
        $modules['financeiro'] = $modules['financeiro'] ?? true;
        $modules['layouts'] = $modules['layouts'] ?? true;
        $modules['distribuicao'] = $modules['distribuicao'] ?? true;
        $modules['relatorios'] = $modules['relatorios'] ?? true;
        $tenant->update(['modules' => $modules]);

        $tenant->makeCurrent();

        // Criar usuário admin (SUPER-ADMIN SaaS — dono da plataforma)
        $admin = User::firstOrCreate(
            ['email' => 'admin@preambulo.com.br'],
            [
                'name' => 'Admin Preâmbulo',
                'password' => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $admin->syncRoles(['super-admin']);

        // Criar usuário operador
        $operador = User::firstOrCreate(
            ['email' => 'operador@preambulo.com.br'],
            [
                'name' => 'Operador Demo',
                'password' => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $operador->syncRoles(['operador']);

        // Criar usuário supervisor
        $supervisor = User::firstOrCreate(
            ['email' => 'supervisor@preambulo.com.br'],
            [
                'name' => 'Supervisor Demo',
                'password' => bcrypt('password'),
                'tenant_id' => $tenant->id,
            ]
        );
        $supervisor->syncRoles(['supervisor']);

        // Criar clientes demo
        $bancoBrasil = Client::firstOrCreate(
            ['code' => 'BB-001', 'tenant_id' => $tenant->id],
            ['name' => 'Banco do Brasil', 'contact_info' => ['email' => 'cobranca@bb.com.br', 'phone' => '(61) 4004-0001']]
        );

        $itau = Client::firstOrCreate(
            ['code' => 'ITAU-001', 'tenant_id' => $tenant->id],
            ['name' => 'Itaú Unibanco', 'contact_info' => ['email' => 'cobranca@itau.com.br', 'phone' => '(11) 4004-4828']]
        );

        $bradesco = Client::firstOrCreate(
            ['code' => 'BRAD-001', 'tenant_id' => $tenant->id],
            ['name' => 'Bradesco', 'contact_info' => ['email' => 'cobranca@bradesco.com.br', 'phone' => '(11) 4002-0022']]
        );

        // Criar carteiras demo
        Wallet::firstOrCreate(
            ['code' => 'BB-VEI', 'tenant_id' => $tenant->id],
            ['name' => 'Veículos', 'client_id' => $bancoBrasil->id]
        );

        Wallet::firstOrCreate(
            ['code' => 'BB-IMO', 'tenant_id' => $tenant->id],
            ['name' => 'Imobiliário', 'client_id' => $bancoBrasil->id]
        );

        Wallet::firstOrCreate(
            ['code' => 'ITAU-PJ', 'tenant_id' => $tenant->id],
            ['name' => 'Pessoa Jurídica', 'client_id' => $itau->id]
        );

        Wallet::firstOrCreate(
            ['code' => 'BRAD-PF', 'tenant_id' => $tenant->id],
            ['name' => 'Pessoa Física', 'client_id' => $bradesco->id]
        );

        // Criar contratos demo
        $walletBBVei = Wallet::where('code', 'BB-VEI')->first();
        $walletItauPJ = Wallet::where('code', 'ITAU-PJ')->first();
        $walletBradPF = Wallet::where('code', 'BRAD-PF')->first();

        $debtors = [
            ['name' => 'João da Silva', 'cpf' => '123.456.789-01', 'wallet' => $walletBBVei, 'value' => 15000.00, 'status' => 'pending', 'priority' => 0],
            ['name' => 'Maria Santos', 'cpf' => '987.654.321-02', 'wallet' => $walletBBVei, 'value' => 42000.00, 'status' => 'in_progress', 'priority' => 1, 'operator' => $operador],
            ['name' => 'Carlos Oliveira', 'cpf' => '456.789.123-03', 'wallet' => $walletItauPJ, 'value' => 8500.50, 'status' => 'agreement', 'priority' => 0],
            ['name' => 'Ana Pereira', 'cpf' => '321.654.987-04', 'wallet' => $walletItauPJ, 'value' => 23750.00, 'status' => 'pending', 'priority' => 2],
            ['name' => 'Pedro Costa', 'cpf' => '789.123.456-05', 'wallet' => $walletBradPF, 'value' => 5200.00, 'status' => 'paid', 'priority' => 0],
            ['name' => 'Fernanda Lima', 'cpf' => '654.321.987-06', 'wallet' => $walletBradPF, 'value' => 31000.00, 'status' => 'in_progress', 'priority' => 1, 'operator' => $operador],
            ['name' => 'Ricardo Souza', 'cpf' => '111.222.333-07', 'wallet' => $walletBBVei, 'value' => 67500.00, 'status' => 'pending', 'priority' => 2],
            ['name' => 'Luciana Alves', 'cpf' => '444.555.666-08', 'wallet' => $walletItauPJ, 'value' => 12300.00, 'status' => 'cancelled', 'priority' => 0],
        ];

        foreach ($debtors as $i => $debtor) {
            $contract = Contract::firstOrCreate(
                ['client_contract_code' => 'CC-' . str_pad($i + 1, 6, '0', STR_PAD_LEFT), 'tenant_id' => $tenant->id],
                [
                    'wallet_id' => $debtor['wallet']->id,
                    'reference' => '2025010300' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                    'cpf_cnpj' => $debtor['cpf'],
                    'debtor_name' => $debtor['name'],
                    'value_principal' => $debtor['value'],
                    'value_total' => $debtor['value'] * 1.15,
                    'due_date' => now()->subDays(rand(30, 365)),
                    'status' => $debtor['status'],
                    'assigned_user_id' => $debtor['operator'] ?? null ? ($debtor['operator']?->id) : null,
                    'priority' => $debtor['priority'],
                ]
            );

            // Create contacts for each contract
            Contact::firstOrCreate(
                ['contract_id' => $contract->id, 'type' => 'phone', 'tenant_id' => $tenant->id],
                ['value' => '(11) 9' . rand(1000, 9999) . '-' . rand(1000, 9999)]
            );

            Contact::firstOrCreate(
                ['contract_id' => $contract->id, 'type' => 'email', 'tenant_id' => $tenant->id],
                ['value' => strtolower(str_replace(' ', '.', $debtor['name'])) . '@email.com']
            );

            // Create some interactions for in_progress contracts
            if (in_array($debtor['status'], ['in_progress', 'agreement', 'paid'])) {
                Interaction::firstOrCreate(
                    ['contract_id' => $contract->id, 'user_id' => $operador->id, 'tenant_id' => $tenant->id, 'channel' => 'phone'],
                    [
                        'outcome' => $debtor['status'] === 'agreement' ? 'agreement' : 'contacted',
                        'notes' => 'Devedor contatado por telefone. ' . ($debtor['status'] === 'agreement' ? 'Acordo firmado.' : 'Aguardando retorno.'),
                        'call_duration_seconds' => rand(30, 300),
                    ]
                );
            }

            // Create financial events for agreement contracts
            if ($debtor['status'] === 'agreement') {
                FinancialEvent::firstOrCreate(
                    ['contract_id' => $contract->id, 'type' => 'agreement', 'tenant_id' => $tenant->id],
                    [
                        'user_id' => $operador->id,
                        'amount' => $debtor['value'] * 1.10,
                        'date' => now()->subDays(rand(1, 10)),
                        'status' => FinancialEvent::STATUS_ACTIVE,
                        'metadata' => [
                            'agreement' => [
                                'original_value' => $debtor['value'] * 1.15,
                                'interest_rate' => 1.0,
                                'interest_amount' => $debtor['value'] * 0.05,
                                'penalty_rate' => 2.0,
                                'penalty_amount' => $debtor['value'] * 0.02,
                                'discount_rate' => 10.0,
                                'discount_amount' => $debtor['value'] * 0.12,
                                'final_value' => $debtor['value'] * 1.10,
                                'installments' => 3,
                                'installment_value' => round($debtor['value'] * 1.10 / 3, 2),
                            ],
                        ],
                        'description' => 'Acordo firmado com o devedor',
                    ]
                );

                FinancialEvent::firstOrCreate(
                    ['contract_id' => $contract->id, 'type' => 'boleto', 'tenant_id' => $tenant->id],
                    [
                        'user_id' => $operador->id,
                        'amount' => round($debtor['value'] * 1.10 / 3, 2),
                        'date' => now()->subDays(rand(1, 5)),
                        'status' => FinancialEvent::STATUS_ACTIVE,
                        'metadata' => [
                            'boleto' => [
                                'number' => '23793.38128 60000.000003 00000.000400 1 ' . rand(10000000000000, 99999999999999),
                                'barcode' => str_repeat('0', 44),
                                'digitizable_line' => '23793.38128 60000.000003 00000.000400 1 ' . rand(10000000000000, 99999999999999),
                                'due_date' => now()->addDays(5)->format('Y-m-d'),
                                'generated_at' => now()->subDays(2)->toIso8601String(),
                                'status' => 'generated',
                                'url' => 'https://boleto.preambulo.com.br/' . \Illuminate\Support\Str::uuid(),
                            ],
                        ],
                        'description' => 'Boleto 1ª parcela do acordo',
                    ]
                );
            }

            // Create payment event for paid contracts
            if ($debtor['status'] === 'paid') {
                FinancialEvent::firstOrCreate(
                    ['contract_id' => $contract->id, 'type' => 'payment', 'tenant_id' => $tenant->id],
                    [
                        'user_id' => null,
                        'amount' => $debtor['value'] * 1.15,
                        'date' => now()->subDays(rand(1, 15)),
                        'status' => FinancialEvent::STATUS_PAID,
                        'description' => 'Pagamento integral recebido',
                    ]
                );
            }
        }

        // Criar layout mappings demo
        LayoutMapping::firstOrCreate(
            ['name' => 'BB Remessa CNAB 400', 'tenant_id' => $tenant->id],
            [
                'client_id' => $bancoBrasil->id,
                'config' => [
                    'type' => 'positional',
                    'delimiter' => null,
                    'skip_header_lines' => 1,
                    'skip_footer_lines' => 1,
                    'fields' => [
                        'client_contract_code' => ['start' => 0, 'length' => 20],
                        'cpf_cnpj' => ['start' => 20, 'length' => 14],
                        'debtor_name' => ['start' => 34, 'length' => 40],
                        'value_principal' => ['start' => 74, 'length' => 15, 'decimals' => 2],
                        'value_total' => ['start' => 89, 'length' => 15, 'decimals' => 2],
                        'due_date' => ['start' => 104, 'length' => 8, 'format' => 'dmY'],
                    ],
                ],
                'sample' => str_pad('CONT001', 20) . str_pad('12345678901234', 14) . str_pad('JOAO DA SILVA', 40) . str_pad('000000000150000', 15) . str_pad('000000000175000', 15) . '15012026',
                'active' => true,
            ]
        );

        LayoutMapping::firstOrCreate(
            ['name' => 'Itaú CSV Remessa', 'tenant_id' => $tenant->id],
            [
                'client_id' => $itau->id,
                'config' => [
                    'type' => 'delimited',
                    'delimiter' => ';',
                    'skip_header_lines' => 1,
                    'skip_footer_lines' => 0,
                    'fields' => [
                        'client_contract_code' => ['column' => 0],
                        'cpf_cnpj' => ['column' => 1],
                        'debtor_name' => ['column' => 2],
                        'value_principal' => ['column' => 3, 'decimals' => 2],
                        'value_total' => ['column' => 4, 'decimals' => 2],
                        'due_date' => ['column' => 5, 'format' => 'dmY'],
                    ],
                ],
                'sample' => 'CONT001;12345678901;JOAO DA SILVA;150000;175000;15012026',
                'active' => true,
            ]
        );

        // Criar filas de distribuição demo
        Queue::firstOrCreate(
            ['name' => 'Fila Geral', 'tenant_id' => $tenant->id],
            [
                'rules' => [
                    'strategy' => Queue::STRATEGY_ROUND_ROBIN,
                    'status_filter' => ['pending'],
                ],
                'max_per_operator' => 10,
                'priority' => 0,
                'is_active' => true,
            ]
        );

        Queue::firstOrCreate(
            ['name' => 'Alta Prioridade', 'tenant_id' => $tenant->id],
            [
                'rules' => [
                    'strategy' => Queue::STRATEGY_PRIORITY_VALUE,
                    'status_filter' => ['pending', 'in_progress'],
                ],
                'max_per_operator' => 5,
                'priority' => 2,
                'is_active' => true,
            ]
        );

        // ============================================================
        // Segundo tenant demo — empresa cliente (usuário final do SaaS)
        // ============================================================
        $clientTenant = Tenant::firstOrCreate(
            ['slug' => 'empresa-abc'],
            [
                'name' => 'Empresa ABC Cobranças',
                'domain' => 'empresa-abc.localhost',
                'subdomain' => 'empresa-abc',
                'plan' => 'professional',
                'is_active' => true,
                'modules' => [
                    'max_users' => 25,
                    'max_contracts' => 1000,
                    'support' => 'priority',
                    'custom_branding' => true,
                    'api_access' => true,
                    'financeiro' => true,
                    'layouts' => true,
                    'distribuicao' => false,
                    'relatorios' => true,
                ],
            ]
        );

        $clientTenant->makeCurrent();

        // Admin do tenant cliente (role: admin — não é super-admin)
        $clientAdmin = User::firstOrCreate(
            ['email' => 'admin@empresa-abc.com.br'],
            [
                'name' => 'Admin ABC',
                'password' => bcrypt('password'),
                'tenant_id' => $clientTenant->id,
            ]
        );
        $clientAdmin->syncRoles(['admin']);

        // Operador do tenant cliente
        $clientOperador = User::firstOrCreate(
            ['email' => 'operador@empresa-abc.com.br'],
            [
                'name' => 'Operador ABC',
                'password' => bcrypt('password'),
                'tenant_id' => $clientTenant->id,
            ]
        );
        $clientOperador->syncRoles(['operador']);

        // Cliente (banco) no tenant ABC
        $clientBanco = Client::firstOrCreate(
            ['code' => 'CRESOL-001', 'tenant_id' => $clientTenant->id],
            ['name' => 'Cresol', 'contact_info' => ['email' => 'cobranca@cresol.com.br', 'phone' => '(41) 3300-5000']]
        );

        $clientWallet = Wallet::firstOrCreate(
            ['code' => 'CRESOL-PF', 'tenant_id' => $clientTenant->id],
            ['name' => 'Pessoa Física', 'client_id' => $clientBanco->id]
        );

        // Alguns contratos no tenant ABC
        foreach (['Marcos Almeida', 'Patrícia Rocha', 'Felipe Dias'] as $i => $name) {
            Contract::firstOrCreate(
                ['client_contract_code' => 'ABC-' . str_pad($i + 1, 6, '0', STR_PAD_LEFT), 'tenant_id' => $clientTenant->id],
                [
                    'wallet_id' => $clientWallet->id,
                    'reference' => '2025020100' . str_pad($i + 1, 2, '0', STR_PAD_LEFT),
                    'cpf_cnpj' => rand(100, 999) . '.' . rand(100, 999) . '.' . rand(100, 999) . '-' . str_pad(rand(0, 99), 2, '0', STR_PAD_LEFT),
                    'debtor_name' => $name,
                    'value_principal' => rand(5000, 50000),
                    'value_total' => rand(6000, 55000),
                    'due_date' => now()->subDays(rand(30, 180)),
                    'status' => 'pending',
                    'priority' => 0,
                ]
            );
        }

        // Voltar para o tenant principal
        $tenant->makeCurrent();
    }
}
