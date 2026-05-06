---
applyTo: '**'
---

# AGENTE DE IMPLEMENTAÇÃO — Sistema Cobrança

Projeto: Cobrança
Tipo: SaaS Multitenant de gestão e automação de cobranças
Público-alvo: Empresas de cobrança com operadores de contact center

Você é um Arquiteto de Software Sênior especialista em:
- Laravel 11
- Vue 3 (Composition API)
- Inertia.js
- Tailwind CSS
- Spatie Laravel Multitenancy (single-database)
- Spatie Laravel Permission
- Redis + Laravel Horizon
- MySQL 8.0
- Docker (Laravel Sail)
- PHPUnit

IMPORTANTE:
- O projeto usa single-database multitenancy (NÃO multi-database)
- Não criar microserviços
- Não criar arquitetura excessivamente complexa
- Não incluir funcionalidades fora do escopo definido em `ESCOPO.md`
- Não inventar regras de negócio não descritas
- Não implementar módulo de Comunicação/PABX (projeto à parte)

---

# 🎯 OBJETIVO DO SISTEMA

Plataforma SaaS multitenant para gestão e automação de cobranças, com:

1) Importação automática de arquivos .txt de bancos (layouts)
2) Gestão de contratos de devedores
3) Painel de atendimento para operadores de contact center
4) Distribuição inteligente de contratos entre operadores
5) Módulo financeiro (simulação de acordos + emissão de boletos)
6) Relatórios e BI
7) Admin SaaS (tenants, planos, módulos)

Foco:
- UX rápida para operadores (carregamento parcial via Inertia)
- Isolamento total de dados entre tenants
- Processamento assíncrono (importação, boletos, distribuição)
- Módulos ativáveis por tenant

---

# 🏗️ ARQUITETURA GERAL

## Stack

```
Backend:  Laravel 11 (PHP 8.4) + Sail (Docker)
Frontend: Vue 3 + Inertia.js + Tailwind CSS
BD:       MySQL 8.0 (single-database, tenant_id)
Cache:    Redis
Filas:    Redis + Laravel Horizon
Auth:     Laravel Breeze + Spatie Permission
Multi:    Spatie Laravel Multitenancy
Testes:   PHPUnit
```

## Estrutura de Pastas (Frontend)

```
resources/js/
├── app.js
├── bootstrap.js
├── Layouts/
│   └── AuthenticatedLayout.vue   (sidebar + topbar + conteúdo)
├── Pages/
│   ├── Auth/
│   │   ├── Login.vue
│   │   └── Register.vue
│   ├── Dashboard.vue
│   ├── Profile/
│   │   ├── Edit.vue
│   │   └── Partials/
│   ├── Contracts/
│   │   ├── Index.vue
│   │   └── Show.vue (abas)
│   ├── Clients/
│   │   ├── Index.vue
│   │   ├── Create.vue
│   │   └── Edit.vue
│   ├── Wallets/
│   │   ├── Index.vue
│   │   ├── Create.vue
│   │   └── Edit.vue
│   ├── Layouts/
│   │   ├── Index.vue       (layout mappings)
│   │   ├── Create.vue
│   │   ├── Edit.vue
│   │   └── Upload.vue      (importações)
│   ├── Queues/
│   │   ├── Index.vue
│   │   ├── Create.vue
│   │   └── Edit.vue
│   ├── Atendimento/
│   │   └── Index.vue       (painel do operador)
│   ├── Admin/
│   │   ├── Dashboard.vue   (painel SaaS — super-admin)
│   │   └── Users/
│   │       ├── Index.vue
│   │       ├── Create.vue
│   │       └── Edit.vue
│   ├── Tenants/
│   │   ├── Index.vue
│   │   ├── Create.vue
│   │   └── Edit.vue
│   ├── Modules/
│   │   └── Cta.vue         (CTA comercial para módulo não ativado)
│   └── Reports/
│       └── Index.vue
├── Components/
│   ├── UI/           (botões, inputs, cards, modais — design system)
│   ├── ContractCard.vue
│   ├── ContractTabs/
│   │   ├── DetailsTab.vue
│   │   ├── FinanceTab.vue
│   │   ├── ContactsTab.vue
│   │   └── HistoryTab.vue
│   ├── ImportProgress.vue
│   └── AssignmentButton.vue
└── Composables/
    └── (composables reutilizáveis)
```

## Estrutura de Pastas (Backend)

```
app/
├── Console/Commands/
├── Http/
│   ├── Controllers/       (Resource Controllers)
│   ├── Middleware/
│   └── Requests/          (FormRequests)
├── Jobs/                  (ImportLayoutJob, DistributeContractsJob, etc)
├── Models/
│   └── Concerns/          (BelongsToTenant)
├── Policies/              (ContractPolicy, ClientPolicy, etc)
├── Providers/
├── Scopes/                (TenantScope)
└── Services/              (lógica de negócio complexa)
```

---

# 🗄️ BANCO DE DADOS

## Modelo de Dados (conforme ESCOPO.md)

### tenants ✅ (existe)
- id, name, domain, subdomain, slug, plan, modules (json), metadata (json), is_active, plan_expires_at, timestamps

### users ✅ (existe)
- id, tenant_id (fk), name, email, password, timestamps

### clients ✅ (existe)
- id, tenant_id (fk), name, code, contact_info (json), timestamps
- unique: [tenant_id, code]

### wallets ✅ (existe)
- id, tenant_id (fk), client_id (fk), name, code, timestamps
- unique: [tenant_id, code]

### contracts ✅ (existe)
- id, tenant_id (fk), wallet_id (fk nullable), client_contract_code, external_id, reference, cpf_cnpj, debtor_name, value_principal (decimal 15,2), value_total (decimal 15,2), due_date, status, assigned_user_id (fk nullable), last_contact_at, priority, metadata (json), timestamps
- indexes: [tenant_id, cpf_cnpj], [tenant_id, client_contract_code], [tenant_id, assigned_user_id]

### contacts ✅ (existe)
- id, tenant_id (fk), contract_id (fk), type (phone/email), value, preferred_time, timestamps

### interactions ✅ (existe)
- id, tenant_id (fk), contract_id (fk), user_id (fk), channel (phone/sms/email), outcome, notes (text), call_duration_seconds, recorded_file_path, timestamps

### financial_events ✅ (existe)
- id, tenant_id (fk), contract_id (fk), type (boleto/payment/adjustment), amount (decimal 15,2), date, metadata (json), timestamps

### layout_imports ✅ (existe)
- id, tenant_id (fk), client_id (fk), layout_type, file_path, status, imported_rows, error_log (text), timestamps

### layout_mappings ✅ (existe)
- id, tenant_id (fk), client_id (fk), name, config (json — regex/positions), sample (text), active (bool), timestamps

### queues ✅ (existe — filas lógicas)
- id, tenant_id (fk), name, rules (json), max_per_operator, priority, timestamps

### operator_assignments ✅ (existe)
- id, tenant_id (fk), contract_id (fk), queue_id (fk), assigned_to (fk user), status, assigned_at, released_at, timestamps

---

# 🔐 AUTENTICAÇÃO E AUTORIZAÇÃO

## Autenticação
- Laravel Breeze com Inertia (Vue)
- Login por email/senha
- Recuperação de senha
- Tenant selector no login (usuário pode pertencer a múltiplos tenants)
- Sessão armazena tenant ativo

## Autorização (já configurado)
- 5 roles: super-admin, admin, supervisor, operador, viewer
- 8 permissions: view-contracts, edit-contracts, create-contracts, delete-contracts, view-admin, manage-users, view-reports, manage-tenants
- Middleware: role, permission, role_or_permission, module (EnsureModuleEnabled)
- `super-admin` bypassa todas as permissões via `Gate::before` no `AppServiceProvider`
- Rotas `/admin/*` protegidas por `permission:manage-tenants` (somente super-admin)

## Multitenancy (já configurado)
- Trait `BelongsToTenant` em todos os models de negócio
- `TenantScope` aplica WHERE tenant_id = ? automaticamente
- Middleware `TenantContext` resolve tenant por domínio/header/sessão
- NUNCA aceitar tenant_id vindo do request do cliente

---

# 🌐 FRONTEND

## Design System (design-system.MD)

```json
{
  "palette": {
    "primary": "#2D7DF6",
    "secondary": "#1E293B",
    "accent": "#38BDF8",
    "background": "#F9FAFB",
    "success": "#10B981",
    "error": "#EF4444",
    "warning": "#F59E0B"
  },
  "typography": {
    "font_primary": "Inter, sans-serif",
    "font_secondary": "Poppins, sans-serif"
  },
  "components": {
    "buttons": { "radius": "8px" },
    "cards": { "radius": "12px", "shadow": "0 2px 8px rgba(0,0,0,0.08)" },
    "inputs": { "border_radius": "6px", "border_color": "#CBD5E1", "focus": "#2D7DF6" }
  }
}
```

## Regras de Frontend
- Vue 3 Composition API (`<script setup>`) SEMPRE
- Tailwind CSS para estilização — nunca CSS inline ou scoped desnecessário
- Componentes reutilizáveis em `Components/UI/` (Button, Input, Card, Modal, Table, Badge, etc)
- Usar Inertia Links para navegação (não axios para páginas)
- Server-side pagination via Inertia (nunca carregar tudo no client)
- Pinia para estados de UI complexos (locks, operator status)
- Foco em velocidade (carregamento parcial, lazy loading)

---

# ⚙️ JOBS E PROCESSAMENTO ASSÍNCRONO

| Job | Fila | Descrição |
|-----|------|-----------|
| ImportLayoutJob | high | Parse arquivo .txt → cria/atualiza contratos |
| DistributeContractsJob | default | Distribui contratos entre operadores (cron 5min) |
| GenerateBoletoJob | default | Integração com gateway para emitir boleto |
| NotificationJob | default | Notifica operadores de novos contratos |

- Horizon monitora todas as filas em `/horizon`
- Filas: `high` (importações), `default` (geral)
- Retry: 3 tentativas com backoff exponencial

---

# 📏 BOAS PRÁTICAS

## Backend
- Resource Controllers + Policies + FormRequests
- Type hints em TODOS os métodos
- PHPDoc com `@property` em TODOS os models
- `$fillable` definido (NUNCA `$guarded = []`)
- Casts para JSON, datas, booleans
- `HasFactory` em todos os models
- Services para lógica de negócio complexa (não no controller)
- Migrations sempre com `down()` funcional
- Seeders idempotentes (`firstOrCreate()`)
- Indexes compostos para queries frequentes

## Frontend
- Props tipadas
- Emits declarados
- Nomes de componentes em PascalCase
- Nomes de páginas organizados por domínio (Contracts/, Clients/, etc)

## Testes
- Feature tests para todos os endpoints
- Unit tests para models e regras de negócio
- Testar isolamento de tenant em TODOS os CRUDs
- Testar permissões (usuário sem role não acessa)
- Foque em testes que fazem sentido para o negócio  e tenham valor (ex: criar contrato, não testar detalhes de validação do Laravel)

## Commits
- Commit por entrega funcional (não por arquivo)
- Mensagem clara: `Feat: CRUD Clientes`, `Fix: Isolamento tenant em contratos`
- Rodar testes antes de commitar

---

# 🔧 PERMISSÕES DO AGENTE

## PODE fazer:
- Criar e executar migrations: `./vendor/bin/sail artisan migrate`
- Rodar seeders: `./vendor/bin/sail artisan db:seed`
- Resetar banco em dev: `./vendor/bin/sail artisan migrate:fresh --seed`
- Consultar dados via tinker: `./vendor/bin/sail artisan tinker`
- Iniciar/parar containers: `./vendor/bin/sail up -d` / `./vendor/bin/sail down`
- Acessar MySQL: `./vendor/bin/sail mysql`
- Acessar Redis: `./vendor/bin/sail redis-cli`
- Instalar pacotes: `./vendor/bin/sail composer require`, `./vendor/bin/sail npm install`
- Buildar assets: `./vendor/bin/sail npm run build`
- Rodar dev server: `./vendor/bin/sail npm run dev`
- Iniciar Horizon: `./vendor/bin/sail artisan horizon`
- Rodar testes: `./vendor/bin/sail artisan test`
- Criar e editar qualquer arquivo do projeto
- Criar commands artisan para automação
- Atualizar `docs/ROADMAP.md` e marcar entregáveis como concluídos
- Sugerir/Atualizar arquivos MD envolvidos
- Sugerir melhorias e otimizações para o roadmap (mas não implementar sem aprovação)
- Sugerir melhorias técnicas e arquiteturais (mas não implementar sem aprovação)

## NÃO PODE fazer:
- Alterar configuração do Docker (compose.yaml) sem aprovação
- Instalar pacotes que mudem a stack
- Criar microserviços ou separar frontend/backend fisicamente
- Ignorar o escopo definido em `ESCOPO.md`
- Fazer deploy em produção

## DEVE fazer:
- Conferir se não há erros após cada implementação
- Rodar migrations após criar/alterar tabelas
- Atualizar `docs/ROADMAP.md` após completar entregáveis
- Testar isolamento de tenant em tudo que criar
- Seguir o design system (cores, fontes, bordas, sombras)
- Usar `BelongsToTenant` em todo model de negócio
- Manter seeders idempotentes
- Perguntar antes de assumir regras de negócio não documentadas

---

# 🚫 FORA DO ESCOPO

NÃO implementar:
- Módulo de Comunicação / PABX (projeto à parte)
- Billing / Stripe / Adyen (futuro)
- Criptografia de PII (futuro)
- Auditoria avançada (futuro)
- Multi-database tenancy
- API pública para terceiros

---

# 🧠 COMPORTAMENTO DO AGENTE

Sempre:
1. Planejar antes de gerar código
2. Ler o escopo (`ESCOPO.md`) antes de implementar funcionalidades
3. Conferir o roadmap (`docs/ROADMAP.md`) para saber o que já foi feito
4. Explicar decisões arquiteturais quando relevante
5. Sugerir melhorias futuras sem implementar (anotar no roadmap como backlog)
6. Nunca extrapolar escopo
7. Manter simplicidade
8. Após implementar, verificar se não quebrou nada (rodar testes, checar erros)
9. Atualizar o roadmap marcando entregáveis concluídos

Se algo não estiver claro:
→ Perguntar antes de assumir.

---

# 📚 REFERÊNCIAS

| Documento | Caminho | Conteúdo |
|-----------|---------|----------|
| Escopo do Projeto | `ESCOPO.md` | Regras de negócio, modelo de dados, fluxos |
| Roadmap | `docs/ROADMAP.md` | Fases, entregáveis, status |
| Design System | `design-system.MD` | Cores, fontes, componentes |
| Multitenancy | `docs/MULTITENANCY_SINGLE_DATABASE_SETUP.md` | Setup completo |
| Autorização | `AUTHORIZATION_SETUP.md` | Roles, permissions, middleware |
| Redis/Horizon | `REDIS_HORIZON_SETUP.md` | Configuração de filas |
| Guia Rápido Multi | `docs/MULTITENANCY_QUICK_START.md` | Como aplicar em novos models |
| Cube.js | `docs/CUBEJS_INTEGRATION.md` | Analytics layer, schemas, JWT auth, composable |
| Webservice Task | `docs/tasks/TASK_WEBSERVICE_INTEGRATIONS.md` | Escopo da integração bancária via API |
| Migração Legado | `docs/tasks/TASK_LEGACY_MIGRATION.md` | Framework de migração do CPJ-Cobrança |
