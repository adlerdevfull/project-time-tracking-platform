# Desafio 3 — Project Management & Time Tracking Platform

---

## 🇬🇧 English

API for tracking projects, tasks and work hours with permission control and performance indicators.

### Stack

- **Backend**: PHP 8.2 + Laravel 11
- **Database**: PostgreSQL 16
- **Cache**: Redis 7
- **Auth**: JWT + RBAC (Spatie Permissions)
- **Infra**: Docker + docker-compose + GitHub Actions CI

### Architecture

Hexagonal (Ports & Adapters) with tactical DDD:

```
src/Domain/         → Pure business rules
src/Application/    → Use cases (Command Handlers)
src/Infrastructure/ → Eloquent, Redis
app/                → HTTP layer (Controllers, Resources)
```

### How to run

```bash
cp .env.example .env
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan jwt:secret
docker compose exec app php artisan migrate --seed
```

- API: http://localhost:8000/api/v1

**Login**: admin@platform.test / password

### Key features

- Daily limit — max 12h/day per user
- Approval workflow — managers approve/reject time entries
- Dashboard — cached indicators (Redis, TTL 5min)
- Subtasks — self-referencing with parent_task_id
- CSV export — streaming for large volumes
- Timezone — stored per entry, default Europe/Madrid
- Permissions — by role (Admin, Manager, Collaborator) and by project membership

### Domain flows

**Project**: `planning` → `active` → `on_hold` → `completed` / `cancelled`

**Task**: `todo` → `in_progress` → `in_review` → `done`

**Time entry**: `pending` → `approved` / `rejected`

### Tests

```bash
docker compose exec app vendor/bin/pest --coverage --min=75
```

---

## 🇪🇸 Español

API para el seguimiento de proyectos, tareas y registro de horas trabajadas con control de permisos e indicadores de rendimiento.

### Stack

- **Backend**: PHP 8.2 + Laravel 11
- **Base de datos**: PostgreSQL 16
- **Caché**: Redis 7
- **Auth**: JWT + RBAC (Spatie Permissions)
- **Infra**: Docker + docker-compose + GitHub Actions CI

### Arquitectura

Hexagonal (Ports & Adapters) con DDD táctico:

```
src/Domain/         → Reglas de negocio puras
src/Application/    → Casos de uso (Command Handlers)
src/Infrastructure/ → Eloquent, Redis
app/                → Capa HTTP (Controllers, Resources)
```

### Cómo ejecutar

```bash
cp .env.example .env
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan jwt:secret
docker compose exec app php artisan migrate --seed
```

- API: http://localhost:8000/api/v1

**Login**: admin@platform.test / password

### Funcionalidades clave

- Límite diario — máximo 12h/día por usuario
- Flujo de aprobación — los managers aprueban/rechazan registros de horas
- Dashboard — indicadores en caché (Redis, TTL 5min)
- Subtareas — auto-referencia con parent_task_id
- Exportación CSV — streaming para grandes volúmenes
- Zona horaria — almacenada por entrada, por defecto Europe/Madrid
- Permisos — por rol (Admin, Manager, Colaborador) y por membresía de proyecto

### Flujos de dominio

**Proyecto**: `planning` → `active` → `on_hold` → `completed` / `cancelled`

**Tarea**: `todo` → `in_progress` → `in_review` → `done`

**Registro de horas**: `pending` → `approved` / `rejected`

### Tests

```bash
docker compose exec app vendor/bin/pest --coverage --min=75
```

---

## 🇧🇷 Português

API para acompanhamento de projetos, tarefas e registro de horas trabalhadas com controle de permissões e indicadores de desempenho.

### Stack

- **Backend**: PHP 8.2 + Laravel 11
- **Banco de dados**: PostgreSQL 16
- **Cache**: Redis 7
- **Auth**: JWT + RBAC (Spatie Permissions)
- **Infra**: Docker + docker-compose + GitHub Actions CI

### Arquitetura

Hexagonal (Ports & Adapters) com DDD tático:

```
src/Domain/         → Regras de negócio puras
src/Application/    → Casos de uso (Command Handlers)
src/Infrastructure/ → Eloquent, Redis
app/                → Camada HTTP (Controllers, Resources)
```

### Como executar

```bash
cp .env.example .env
docker compose up -d
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan jwt:secret
docker compose exec app php artisan migrate --seed
```

- API: http://localhost:8000/api/v1

**Login**: admin@platform.test / password

### Funcionalidades principais

- Limite diário — máximo 12h/dia por usuário
- Fluxo de aprovação — gerentes aprovam/rejeitam registros de horas
- Dashboard — indicadores em cache (Redis, TTL 5min)
- Subtarefas — auto-referência com parent_task_id
- Exportação CSV — streaming para grandes volumes
- Timezone — armazenado por entrada, padrão Europe/Madrid
- Permissões — por role (Admin, Manager, Colaborador) e por membros do projeto

### Fluxos de domínio

**Projeto**: `planning` → `active` → `on_hold` → `completed` / `cancelled`

**Tarefa**: `todo` → `in_progress` → `in_review` → `done`

**Registro de horas**: `pending` → `approved` / `rejected`

### Testes

```bash
docker compose exec app vendor/bin/pest --coverage --min=75
```
