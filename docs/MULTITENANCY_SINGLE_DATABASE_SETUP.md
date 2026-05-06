# 🏢 Multitenancy Setup - Single Database Mode

## 📋 Visão Geral

Este projeto usa **Spatie Laravel Multitenancy** em modo **single-database**, onde todos os tenants compartilham o mesmo banco de dados, mas os dados são isolados logicamente através da coluna `tenant_id`.

## ✅ Componentes Instalados

### 1. **Pacote Spatie Multitenancy**
```bash
composer require spatie/laravel-multitenancy
```

### 2. **Configuração** (`config/multitenancy.php`)
- ✅ Single-database mode ativado (SwitchTenantDatabaseTask desabilitado)
- ✅ Tenant model: `App\Models\Tenant`
- ✅ Queues tenant-aware por padrão
- ✅ Cache isolado por tenant (PrefixCacheTask)

### 3. **Global Scope** (`app/Scopes/TenantScope.php`)
Aplica automaticamente `WHERE tenant_id = ?` em todas as queries.

**Funcionalidades:**
- ✅ Filtragem automática por `tenant_id`
- ✅ Métodos extras: `withoutTenant()`, `withTenant()`, `onlyTenant()`
- ✅ Integração com Eloquent

### 4. **Trait BelongsToTenant** (`app/Models/Concerns/BelongsToTenant.php`)
Trait para aplicar em models que devem ser isolados por tenant.

**Funcionalidades:**
- ✅ Aplica TenantScope automaticamente
- ✅ Define `tenant_id` automaticamente ao criar registros
- ✅ Relationship com Tenant: `$model->tenant`
- ✅ Scopes: `withoutTenant()`, `forTenant($id)`

### 5. **Middleware TenantContext** (`app/Http/Middleware/TenantContext.php`)
Define o tenant ativo com base na requisição.

**Estratégias de resolução:**
1. ✅ Subdomínio/Domínio (`tenant1.app.com`)
2. ✅ Parâmetro de rota (`/tenants/{tenant}/...`)
3. ✅ Header HTTP (`X-Tenant-ID: 1`)
4. ✅ Sessão (`session('tenant_id')`)

## 🚀 Como Usar

### 1. Aplicar o Trait em Models

```php
<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use BelongsToTenant;

    protected $fillable = ['title', 'value', 'tenant_id'];
}
```

### 2. Migrations devem incluir `tenant_id`

```php
Schema::create('contracts', function (Blueprint $table) {
    $table->id();
    $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
    $table->string('title');
    $table->decimal('value', 10, 2);
    $table->timestamps();
    
    $table->index('tenant_id');
});
```

### 3. Definir Tenant Atual

```php
// Via middleware (automático para requests HTTP)
// O middleware TenantContext já resolve isso

// Manualmente em comandos/jobs
$tenant = Tenant::find(1);
$tenant->makeCurrent();

// Verificar tenant atual
$currentTenant = app('currentTenant');
```

### 4. Queries sem Filtro de Tenant

```php
// Desabilitar scope temporariamente
$allUsers = User::withoutTenant()->get();

// Query para tenant específico
$usersFromTenant2 = User::forTenant(2)->get();
```

## 🧪 Testar a Configuração

Execute o comando de teste:

```bash
./vendor/bin/sail artisan multitenancy:test-setup
```

**O que é testado:**
- ✅ Configuração do arquivo `multitenancy.php`
- ✅ Estrutura do banco de dados (tabelas e colunas)
- ✅ Criação de tenants
- ✅ Isolamento de dados entre tenants
- ✅ Global scope funcionando

## 📊 Estrutura do Banco de Dados

### Tabela `tenants`
```sql
CREATE TABLE tenants (
    id BIGINT PRIMARY KEY,
    name VARCHAR(255),
    domain VARCHAR(255) UNIQUE,
    subdomain VARCHAR(255) UNIQUE,
    slug VARCHAR(255) UNIQUE,
    plan VARCHAR(255) DEFAULT 'basic',
    modules JSON,
    metadata JSON,
    is_active BOOLEAN DEFAULT true,
    plan_expires_at TIMESTAMP NULL,
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Exemplo: Tabela `users`
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY,
    tenant_id BIGINT NOT NULL,
    name VARCHAR(255),
    email VARCHAR(255),
    password VARCHAR(255),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (tenant_id) REFERENCES tenants(id) ON DELETE CASCADE,
    INDEX idx_tenant_id (tenant_id)
);
```

## 🔒 Segurança e Boas Práticas

### ✅ **Sempre use o Trait**
```php
// ✓ Correto
class Invoice extends Model
{
    use BelongsToTenant;
}

// ✗ Errado - dados não serão isolados
class Invoice extends Model
{
    // Sem o trait
}
```

### ✅ **Valide tenant_id nas APIs**
```php
public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        // Nunca aceite tenant_id do cliente!
    ]);
    
    // O tenant_id será definido automaticamente
    $contract = Contract::create($request->only('title', 'value'));
}
```

### ✅ **Use Indexes**
Sempre adicione index na coluna `tenant_id` para performance:
```php
$table->index('tenant_id');
```

### ✅ **Teste Isolamento**
```php
// Teste que dados de um tenant não vazam para outro
$tenant1->makeCurrent();
$contracts1 = Contract::all(); // Apenas contratos do tenant 1

$tenant2->makeCurrent();
$contracts2 = Contract::all(); // Apenas contratos do tenant 2
```

## 🐛 Troubleshooting

### Problema: Queries retornam dados de todos os tenants
**Solução:** Certifique-se que o model usa o trait `BelongsToTenant`

### Problema: tenant_id não é definido automaticamente
**Solução:** Verifique se há um tenant atual: `app('currentTenant')`

### Problema: Erro "Column 'tenant_id' doesn't exist"
**Solução:** Execute a migration para adicionar a coluna:
```bash
./vendor/bin/sail artisan migrate
```

## 📚 Recursos Adicionais

- [Documentação Oficial Spatie](https://spatie.be/docs/laravel-multitenancy)
- [GitHub do Pacote](https://github.com/spatie/laravel-multitenancy)

## ✅ Checklist de Implementação

- [x] Pacote `spatie/laravel-multitenancy` instalado
- [x] Config publicado e configurado para single-database
- [x] Global scope `TenantScope` criado
- [x] Trait `BelongsToTenant` criado
- [x] Middleware `TenantContext` criado e registrado
- [x] Migrations com `tenant_id` criadas
- [x] Comando de teste criado
- [x] Documentação completa

**Status:** ✅ **SETUP COMPLETO E FUNCIONAL**
