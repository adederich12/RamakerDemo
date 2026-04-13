# Ramaker & Associates — Demo Project

Hi! I'm Alex Dederich. This repository is a Todo list application I built as a technical demonstration for Ramaker & Associates. It showcases a full-stack TALL stack application with a production-grade AWS deployment.

The live app is running at: **http://Ramake-Farga-UjiBHFpTW65k-488353192.us-west-2.elb.amazonaws.com**

---

## What it does

A multi-user Todo list manager with user authentication. Each user can create, edit, complete, and delete their own todos, filter by status, and interact with the app via a REST API secured with token authentication.

---

## Tech stack

| Layer | Technology |
|---|---|
| Language | PHP 8.4 |
| Framework | Laravel 13 |
| Frontend | Livewire, Alpine.js, Tailwind CSS |
| Database | PostgreSQL 16 |
| API Auth | Laravel Sanctum |
| Testing | PHPUnit (unit + feature), Playwright (E2E) |
| Containers | Docker (multi-stage build) |
| Cloud | AWS ECS Fargate, RDS, ALB, ECR, Secrets Manager |
| Infra as Code | AWS CDK (TypeScript) |

---

## Project structure

```
app/
  Http/Controllers/Api/   — REST API controllers (auth + todos)
  Livewire/               — TodoList Livewire component
  Models/                 — User, Todo
  Policies/               — TodoPolicy (ownership enforcement)
infrastructure/
  lib/ramaker-todo-stack.ts  — Full CDK stack definition
tests/
  Unit/                   — Model and policy unit tests
  Feature/Api/            — API integration tests
  e2e/                    — Playwright end-to-end tests
```

---

## REST API

Authenticate via `POST /api/login` to receive a bearer token, then include it as `Authorization: Bearer <token>` on subsequent requests.

| Method | Endpoint | Description |
|---|---|---|
| POST | `/api/login` | Authenticate, receive token |
| POST | `/api/logout` | Revoke current token |
| GET | `/api/todos` | List authenticated user's todos |
| POST | `/api/todos` | Create a todo |
| PUT | `/api/todos/{id}` | Update a todo's title |
| PATCH | `/api/todos/{id}/complete` | Toggle completed status |
| DELETE | `/api/todos/{id}` | Delete a todo |

---

## AWS Infrastructure

The entire cloud environment is defined in a single TypeScript CDK stack (`infrastructure/lib/ramaker-todo-stack.ts`) and can be provisioned or torn down with one command.

- **ECS Fargate** — runs the containerised app; no EC2 instances to manage
- **Application Load Balancer** — public entry point, forwards to healthy Fargate tasks
- **RDS PostgreSQL 16** — private subnet, never internet-accessible
- **AWS Secrets Manager** — APP_KEY and database credentials injected at runtime; nothing sensitive is in the image
- **ECR** — Docker image registry; deploy script builds, pushes, and triggers a rolling ECS update

---

## Running locally

**Prerequisites:** PHP 8.4, Composer, Node.js, PostgreSQL

```bash
composer install
npm install
cp .env.example .env        # configure DB_* variables
php artisan key:generate
php artisan migrate
npm run dev                 # start Vite dev server
php artisan serve
```

**Tests:**

```bash
npm test              # PHPUnit (uses SQLite in-memory)
npm run test:e2e      # Playwright E2E (requires a running app)
```

**Deploy to AWS:**

```bash
npm run cdk:deploy    # provision infrastructure (first time)
npm run deploy:app    # build image, push to ECR, force ECS redeploy
```

---

Thanks for taking the time to look through this. Happy to walk through any part of it.

**— Alex Dederich**
