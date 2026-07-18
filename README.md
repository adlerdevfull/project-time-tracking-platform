# Project Management & Time Tracking Platform


> **Languages / Idiomas / Idiomas:** [English](#-english) · [Español](#-español) · [Português](#-português)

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

### Delivery phases

This repository was built in progressive phases (see commit history):

| Phase | Focus |
|-------|--------|
| 1. Scaffold | Bootstrap Laravel API, tooling and ignore rules |
| 2. Domain | Business entities, value objects and repository ports |
| 3. Application | Use-case handlers (commands / services) |
| 4. Infrastructure | Eloquent adapters, Redis and providers |
| 5. API | HTTP controllers, requests, resources and routes |
| 6. Database | Migrations and seeders |
| 7. Config | App, auth, cache, queue configuration |
| 8. Docker | Dockerfile + docker-compose local stack |
| 9. Frontend tooling | Vite, Tailwind and SPA scaffold |
| 10. Frontend UI | Pages, hooks and API client |
| 11. Tests | Unit and feature tests |
| 12. Docs & CI | README multi-language and GitHub Actions |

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

### Fases de entrega

Este repositorio se construyó en fases progresivas (ver historial de commits):

| Fase | Enfoque |
|-------|--------|
| 1. Scaffold | Bootstrap de la API Laravel, tooling e ignore rules |
| 2. Dominio | Entidades, value objects e interfaces de repositorio |
| 3. Aplicación | Handlers de casos de uso (commands / services) |
| 4. Infraestructura | Adapters Eloquent, Redis y providers |
| 5. API | Controllers HTTP, requests, resources y rutas |
| 6. Base de datos | Migraciones y seeders |
| 7. Config | Configuración de app, auth, cache y colas |
| 8. Docker | Dockerfile + docker-compose local |
| 9. Frontend tooling | Vite, Tailwind y scaffold SPA |
| 10. Frontend UI | Páginas, hooks y cliente API |
| 11. Tests | Tests unitarios y de feature |
| 12. Docs & CI | README multi-idioma y GitHub Actions |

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

### Fases de entrega

Este repositório foi construído em fases progressivas (ver histórico de commits):

| Fase | Foco |
|-------|--------|
| 1. Scaffold | Bootstrap da API Laravel, tooling e ignore rules |
| 2. Domínio | Entidades, value objects e portas de repositório |
| 3. Aplicação | Handlers de casos de uso (commands / services) |
| 4. Infraestrutura | Adapters Eloquent, Redis e providers |
| 5. API | Controllers HTTP, requests, resources e rotas |
| 6. Banco de dados | Migrations e seeders |
| 7. Config | Configuração de app, auth, cache e filas |
| 8. Docker | Dockerfile + docker-compose local |
| 9. Frontend tooling | Vite, Tailwind e scaffold SPA |
| 10. Frontend UI | Páginas, hooks e cliente da API |
| 11. Testes | Testes unitários e de feature |
| 12. Docs & CI | README multi-idioma e GitHub Actions |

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
