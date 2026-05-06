# 🎯 Multitenancy - Guia de Uso Rápido

## ✅ Resumo da Implementação

O **Spatie Laravel Multitenancy** está **100% configurado e funcional** em modo single-database!

## 🚀 Como Aplicar em Novos Models

### Passo 1: Adicionar o Trait

```php
<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use BelongsToTenant; // 👈 Adicione esta linha

    protected $fillable = [
        'title',
        'description',
        'value',
        'status',
        // NÃO inclua 'tenant_id' aqui - é definido automaticamente
    ];
}
```

### Passo 2: Criar Migration com tenant_id

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            
            // 👇 Campo obrigatório para multitenancy
            $table->foreignId('tenant_id')
                  ->constrained()
                  ->cascadeOnDelete();
            
            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('value', 10, 2);
            $table->string('status')->default('draft');
            $table->timestamps();
            
            // 👇 Index para performance
            $table->index('tenant_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};
```

### Passo 3: Usar Normalmente

```php
// ✅ Queries automáticas com tenant_id
$contracts = Contract::all(); // Retorna apenas contratos do tenant atual

$contract = Contract::create([
    'title' => 'Novo Contrato',
    'value' => 1000.00,
    // tenant_id é definido automaticamente!
]);

// ✅ Relationships funcionam normalmente
$user->contracts; // Apenas contratos do mesmo tenant
```

## 🔧 Casos de Uso Especiais

### Desabilitar Filtro de Tenant Temporariamente

```php
// Buscar em todos os tenants (admin only!)
$allContracts = Contract::withoutTenant()->get();

// Buscar em tenant específico
$specificContracts = Contract::forTenant(2)->get();
```

### Definir Tenant Manualmente (Commands/Jobs)

```php
use App\Models\Tenant;

// Em um command ou job
$tenant = Tenant::find(1);
$tenant->makeCurrent();

// Agora todas as queries usarão este tenant
$contracts = Contract::all();
```

### APIs com Múltiplos Tenants

```php
// Via Header HTTP
// X-Tenant-ID: 1

// Via Rota
Route::prefix('tenants/{tenant}')->group(function () {
    Route::get('/contracts', [ContractController::class, 'index']);
});

// Via Subdomain
// tenant1.app.com -> resolve automaticamente
```

## 🧪 Validar Isolamento de Dados

Execute o comando de teste:

```bash
./vendor/bin/sail artisan multitenancy:test-setup
```

**Resultado esperado:**
```
✅ All multitenancy tests passed!
```

## ⚠️ Avisos Importantes

### 🚫 NUNCA faça isso:

```php
// ❌ Aceitar tenant_id do cliente
$contract = Contract::create([
    'tenant_id' => $request->tenant_id, // INSEGURO!
    'title' => $request->title,
]);

// ❌ Queries sem filtro em produção
Contract::withoutTenant()->get(); // Vaza dados!

// ❌ Esquecer de adicionar o Trait
class Contract extends Model
{
    // Sem o BelongsToTenant - dados não isolados!
}
```

### ✅ SEMPRE faça isso:

```php
// ✓ Deixe o sistema definir tenant_id
$contract = Contract::create([
    'title' => $request->title,
    // tenant_id adicionado automaticamente
]);

// ✓ Use o Trait em todos os models com tenant
class Contract extends Model
{
    use BelongsToTenant;
}

// ✓ Adicione indexes
$table->index('tenant_id');
```

## 📊 Models Já Configurados

- ✅ `User` - Usa `BelongsToTenant`
- ✅ `Tenant` - Model principal (não precisa do trait)

## 🎯 Próximos Passos

1. Criar models de negócio (Contract, Invoice, etc)
2. Aplicar o trait `BelongsToTenant`
3. Adicionar `tenant_id` nas migrations
4. Testar isolamento

**Status:** 🟢 **PRONTO PARA USO EM PRODUÇÃO**
