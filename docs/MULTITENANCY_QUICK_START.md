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
        Schema::create('articles', function (Blueprint $table) {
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
        Schema::dropIfExists('articles');
    }
};
```

### Passo 3: Usar Normalmente

```php
// ✅ Queries automáticas com tenant_id
$articles = Article::all(); // Returns only records for the current tenant

$contract = Contract::create([
    'title' => 'Novo Contrato',
    'value' => 1000.00,
    // tenant_id é definido automaticamente!
]);

// ✅ Relationships funcionam normalmente
$user->articles; // Returns only records from the same tenant
```

## 🔧 Casos de Uso Especiais

### Desabilitar Filtro de Tenant Temporariamente

```php
// Buscar em todos os tenants (admin only!)
$allArticles = Article::withoutTenant()->get();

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
$articles = Article::all();
```

### APIs com Múltiplos Tenants

```php
// Via Header HTTP
// X-Tenant-ID: 1

// Via Rota
Route::prefix('tenants/{tenant}')->group(function () {
    Route::get('/articles', [ArticleController::class, 'index']);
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
$article = Article::create([
    'tenant_id' => $request->tenant_id, // INSEGURO!
    'title' => $request->title,
]);

// ❌ Queries sem filtro em produção
Article::withoutTenant()->get(); // Vaza dados!

// ❌ Esquecer de adicionar o Trait
class Article extends Model
{
    // Sem o BelongsToTenant - dados não isolados!
}
```

### ✅ SEMPRE faça isso:

```php
// ✓ Deixe o sistema definir tenant_id
$article = Article::create([
    'title' => $request->title,
    // tenant_id adicionado automaticamente
]);

// ✓ Use o Trait em todos os models com tenant
class Article extends Model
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

1. Create business models (Article, Invoice, etc)
2. Apply the `BelongsToTenant` trait
3. Add `tenant_id` to migrations
4. Test isolation

**Status:** 🟢 **PRONTO PARA USO EM PRODUÇÃO**
