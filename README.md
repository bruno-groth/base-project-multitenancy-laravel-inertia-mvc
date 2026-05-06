# Sistema Cobrança

Plataforma SaaS multitenant para gestão e automação de cobranças, desenvolvida pela **Preâmbulo**.

## Stack

| Camada | Tecnologia |
|--------|-----------|
| Backend | Laravel 11 (PHP 8.4) |
| Frontend | Vue 3 (Composition API) + Inertia.js + Tailwind CSS |
| Banco de dados | MySQL 8.0 (single-database multitenancy) |
| Cache / Filas | Redis + Laravel Horizon |
| Analytics | Cube.js v0.36 (container Docker separado) |
| Gráficos | Chart.js + vue-chartjs |
| Auth | Laravel Breeze + Spatie Permission |
| Multitenancy | Spatie Laravel Multitenancy (single-database) |
| Testes | PHPUnit (168 testes / 739 assertions) |
| Infra | Docker via Laravel Sail |

## Pré-requisitos

- **Docker** e **Docker Compose** instalados
- **Git**
- Nenhuma instalação local de PHP, Node ou MySQL é necessária — tudo roda via Sail

## Instalação

### 1. Clonar o repositório

```bash
git clone <url-do-repositorio> cobranca
cd cobranca
```

### 2. Copiar o `.env`

```bash
cp .env.example .env
```

Edite o `.env` e adicione/ajuste as variáveis abaixo (valores sugeridos para dev):

```env
APP_PORT=8090
FORWARD_DB_PORT=3307

DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=cobranca
DB_USERNAME=sail
DB_PASSWORD=password

CACHE_STORE=redis
QUEUE_CONNECTION=redis
SESSION_DRIVER=redis

REDIS_HOST=redis

CUBEJS_API_SECRET=cubejs-secret-change-in-production
CUBEJS_URL=http://localhost:4000/cubejs-api/v1
CUBEJS_DEV_MODE=true
CUBEJS_TOKEN_TTL=1800
CUBEJS_CORS_ALLOWED_ORIGINS=http://localhost:8090,http://localhost:5173
FORWARD_CUBEJS_PORT=4000
VITE_CUBEJS_API_URL=http://localhost:4000/cubejs-api/v1
```

### 3. Instalar dependências PHP (via Sail bootstrap)

Na primeira vez, sem o Sail disponível ainda, use o container temporário:

```bash
docker run --rm \
    -u "$(id -u):$(id -g)" \
    -v "$(pwd):/var/www/html" \
    -w /var/www/html \
    laravelsail/php84-composer:latest \
    composer install --ignore-platform-reqs
```

### 4. Subir os containers

```bash
./vendor/bin/sail up -d
```

Isso inicia 5 serviços:
- **laravel.test** — App Laravel (porta `8090`)
- **mysql** — MySQL 8.0 (porta `3307`)
- **redis** — Redis (porta `6379`)
- **node** — Node.js 20
- **cubejs** — Cube.js Analytics (porta `4000`)

### 5. Gerar app key

```bash
./vendor/bin/sail artisan key:generate
```

### 6. Instalar dependências Node

```bash
./vendor/bin/sail npm install
```

### 7. Rodar migrations e seeders

```bash
./vendor/bin/sail artisan migrate:fresh --seed
```

O seeder cria:
- 2 tenants (Preâmbulo e Empresa ABC)
- Roles e permissions
- Usuários de teste (ver seção Credenciais)
- Dados de exemplo (clientes, carteiras, contratos, interações, filas)

### 8. Compilar assets

**Desenvolvimento (hot reload):**

```bash
./vendor/bin/sail npm run dev
```

**Build de produção:**

```bash
./vendor/bin/sail npm run build
```

## Acessar o sistema

| Serviço | URL |
|---------|-----|
| Aplicação | http://localhost:8090 |
| Cube.js Playground | http://localhost:4000 |
| Laravel Horizon | http://localhost:8090/horizon |

## Credenciais de teste

| Email | Senha | Role | Tenant |
|-------|-------|------|--------|
| `admin@preambulo.com.br` | `password` | super-admin | Preâmbulo Cobranças |
| `supervisor@preambulo.com.br` | `password` | supervisor | Preâmbulo Cobranças |
| `operador@preambulo.com.br` | `password` | operador | Preâmbulo Cobranças |
| `admin@empresa-abc.com.br` | `password` | admin | Empresa ABC Cobranças |
| `operador@empresa-abc.com.br` | `password` | operador | Empresa ABC Cobranças |

## Comandos do dia a dia

Todos os comandos usam `./vendor/bin/sail` como prefixo. Dica: crie um alias:

```bash
alias sail='./vendor/bin/sail'
```

### Containers

```bash
sail up -d          # Subir containers
sail down           # Parar containers
sail restart        # Reiniciar
```

### Artisan

```bash
sail artisan migrate                   # Rodar migrations
sail artisan migrate:fresh --seed      # Resetar banco + seed
sail artisan db:seed                   # Rodar seeders
sail artisan tinker                    # Console interativo
sail artisan route:list                # Listar rotas
sail artisan horizon                   # Iniciar Horizon (processar jobs)
sail artisan queue:work                # Worker de filas (alternativa ao Horizon)
sail artisan schedule:run              # Rodar scheduler manualmente
```

### Testes

```bash
sail artisan test                      # Rodar todos os testes
sail artisan test --filter=ContractTest  # Rodar teste específico
sail artisan test --parallel           # Rodar em paralelo
```

### NPM

```bash
sail npm run dev       # Dev server com hot reload
sail npm run build     # Build para produção
```

### Banco de dados

```bash
sail mysql             # Acessar console MySQL
sail redis-cli         # Acessar console Redis
```

### Instalar pacotes

```bash
sail composer require pacote/nome      # PHP
sail npm install pacote                # Node
```

## Estrutura do projeto

```
├── app/
│   ├── Http/Controllers/     # Resource Controllers
│   ├── Http/Middleware/       # TenantContext, EnsureModuleEnabled
│   ├── Http/Requests/        # FormRequests
│   ├── Jobs/                 # ImportLayoutJob, DistributeContractsJob, etc
│   ├── Models/               # Eloquent models (com BelongsToTenant)
│   ├── Policies/             # Authorization policies
│   ├── Scopes/               # TenantScope
│   └── Services/             # Lógica de negócio
├── config/
│   ├── cube.php              # Config do Cube.js
│   ├── multitenancy.php      # Config da multitenancy
│   └── permission.php        # Config do Spatie Permission
├── cube/
│   ├── cube.js               # Config Cube.js (queryRewrite, CORS)
│   └── model/cubes/          # 9 schemas (contracts, interactions, etc)
├── database/
│   ├── factories/            # Model factories
│   ├── migrations/           # Migrations
│   └── seeders/              # Seeders idempotentes
├── resources/js/
│   ├── Components/           # Componentes Vue reutilizáveis
│   │   ├── Charts/           # BarChart, LineChart, DoughnutChart
│   │   ├── ContractTabs/     # Abas do contrato
│   │   └── UI/               # Design system (Button, Input, Card, etc)
│   ├── Composables/          # useCubeQuery, etc
│   ├── Layouts/              # AuthenticatedLayout
│   └── Pages/                # Páginas Inertia (por domínio)
├── routes/
│   └── web.php               # Todas as rotas
├── tests/
│   ├── Feature/              # Testes de integração
│   └── Unit/                 # Testes unitários
├── compose.yaml              # Docker Compose (Sail)
├── ESCOPO.md                 # Escopo completo do projeto
└── docs/
    ├── ROADMAP.md            # Fases e progresso
    ├── CUBEJS_INTEGRATION.md # Documentação Cube.js
    └── tasks/                # Tarefas técnicas detalhadas
```

## Módulos

O sistema possui módulos ativáveis por tenant:

| Módulo | Descrição |
|--------|-----------|
| `financeiro` | Simulação de acordos, emissão de boletos |
| `layouts` | Importação de arquivos .txt com layouts configuráveis |
| `distribuicao` | Filas de distribuição + painel do operador |
| `relatorios` | Relatórios, BI e exportação CSV |

Módulos são controlados no JSON `modules` do tenant. O middleware `EnsureModuleEnabled` protege as rotas. Se o módulo não está ativo, o usuário é redirecionado para uma página CTA comercial.

## Multitenancy

- **Single-database**: todas as tabelas têm `tenant_id`
- **TenantScope**: global scope que filtra automaticamente por tenant
- **BelongsToTenant**: trait que seta `tenant_id` no boot do model
- **TenantContext middleware**: resolve tenant por domínio/header/sessão
- **Cube.js**: isolamento via `queryRewrite` (injeta filtro `tenant_id` em toda query)

## Jobs e filas

| Job | Fila | Descrição |
|-----|------|-----------|
| `ImportLayoutJob` | high | Processa arquivo .txt e cria/atualiza contratos |
| `DistributeContractsJob` | default | Distribui contratos para operadores (cron 5min) |
| `GenerateBoletoJob` | default | Gera boleto via gateway bancário |

Para processar jobs em desenvolvimento:

```bash
sail artisan horizon
```

O Horizon fica disponível em http://localhost:8090/horizon.

## Documentação

| Documento | Descrição |
|-----------|-----------|
| `ESCOPO.md` | Escopo completo, modelo de dados, fluxos |
| `docs/ROADMAP.md` | Fases do projeto e status |
| `docs/CUBEJS_INTEGRATION.md` | Integração Cube.js (analytics) |
| `docs/MULTITENANCY_SINGLE_DATABASE_SETUP.md` | Setup da multitenancy |
| `AUTHORIZATION_SETUP.md` | Roles, permissions, middleware |
| `REDIS_HORIZON_SETUP.md` | Setup de Redis e Horizon |
| `design-system.MD` | Design system (cores, fontes, componentes) |
| `docs/tasks/TASK_WEBSERVICE_INTEGRATIONS.md` | Integrações bancárias via API |
| `docs/tasks/TASK_LEGACY_MIGRATION.md` | Migração do sistema legado |

## Troubleshooting

### Containers não sobem

```bash
sail down -v           # Remove volumes
sail build --no-cache  # Rebuild
sail up -d
```

### MySQL não conecta

Verifique se `FORWARD_DB_PORT` não conflita com outro MySQL local. O padrão do projeto é `3307`.

### Erro de permissão em storage/

```bash
sail artisan storage:link
chmod -R 775 storage bootstrap/cache
```

### Assets não carregam (CSS/JS)

```bash
sail npm run dev       # Em desenvolvimento
sail npm run build     # Para produção
```

### Cube.js não responde

Verifique se o container está rodando:

```bash
sail ps
docker logs cobranca-cubejs-1
```

Confirme que `CUBEJS_API_SECRET` no `.env` é o mesmo valor usado pelo container.
