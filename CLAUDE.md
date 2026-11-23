# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) and AI coding assistants when working with code in this repository.

## Overview

**SPOT (Sistem Pemasaran Otomatis Terpadu)** is an enterprise-grade autonomous marketing and sales operations platform developed by PT. Razen Smart Service. It is built as a distributed monorepo comprising three cooperating services:

1. **Core Backend & UI (`fullstack/`)**: Laravel 13 (PHP 8.3+), Tailwind CSS v4, Vite 6, SQLite/MySQL.
2. **AI Intelligence Microservice (`api/`)**: FastAPI (Python 3.11+), LiteLLM (Gemini, Claude, OpenAI), Qdrant Vector DB.
3. **WhatsApp Gateway Service (`wa-service/`)**: Node.js 22+, TypeScript, Express, `@whiskeysockets/baileys`.

See [docs/01-architecture-and-flows.md](docs/01-architecture-and-flows.md) for full system topology and data flows.

---

## Development Commands

All operational tasks are orchestrated through the root `Makefile`:

```bash
# Setup & Dependency Installation
make install          # Install dependencies for all services (Composer, npm, Python venv)
make setup            # Alias for make install

# Running Development Servers
make dev-all          # Start all services concurrently (Laravel :8000, Vite :5173, AI :8001, WA :8002)
make dev              # Run AI Microservice (:8001) & WA Gateway (:8002)
make dev-services     # Alias for make dev
make stop             # Terminate all processes running on ports 8000, 8001, 8002, 5173

# Component-Specific Dev Servers
make dev-fullstack    # Run Laravel dev server only (php artisan serve --port=8000)
make dev-vite         # Run Vite dev server for frontend asset compilation (:5173)
make dev-api          # Run FastAPI AI service with hot-reload (:8001)
make dev-wa           # Run Baileys WhatsApp Gateway (:8002)

# Database Management
make migrate          # Run Laravel database migrations (fullstack)
make seed             # Seed default roles, demo accounts, and sample catalogs

# Testing & Quality Assurance
make test             # Run test suites for both Laravel and FastAPI
make test-fullstack   # Run Laravel PHPUnit/Pest tests (cd fullstack && php artisan test)
make test-api         # Run Python pytest tests (cd api && pytest)

# Tunneling
make tunnel           # Cloudflare quick tunnel for local Nginx (:8990)
make tunnel-domain    # Tunnel to domain crashyet.tech
```

---

## Service Port Matrix

| Service | Port | Default URL | Description |
|:---|:---:|:---|:---|
| **Fullstack (Laravel)** | `8000` | `http://localhost:8000` | Web portal, CRM, admin & landing pages |
| **Vite Dev Server** | `5173` | `http://localhost:5173` | Tailwind CSS v4 & JS Hot Module Replacement |
| **AI Microservice** | `8001` | `http://localhost:8001` (`/docs` for Swagger) | FastAPI research, RAG, & compliance engine |
| **WhatsApp Gateway** | `8002` | `http://localhost:8002` | Baileys multi-device socket & webhook dispatcher |

---

## Architecture & Code Rules

When implementing or modifying code in this repository, strictly adhere to these 4 core tenets:

### 1. Multi-Brand Data Isolation
- SPOT is a multi-tenant platform where each brand is strictly isolated.
- Every Eloquent model related to business data (Lead, Product, Campaign, Order, Conversation) MUST utilize brand scoping (`ScopeBrand` or explicit `brand_id` filtering).
- Never allow cross-brand data leaks in controllers, API endpoints, or database queries.

### 2. Dynamic Product Schema (Zero-Migration)
- Products are dynamic and must NOT require new database migrations to add custom attributes.
- Use `ProductType` and `ProductTypeField` models. Custom attributes are stored in JSON / EAV mapping.

### 3. Zero-Price Hallucination in AI
- Chatbot queries and proposal generation MUST NOT invent product prices or promotional discounts.
- All price quotes must be retrieved directly from the verified database or active Qdrant vector collection for the designated `brand_id` and `product_id`.

### 4. UU PDP No. 27/2022 Data Privacy Compliance
- Personal Identifiable Information (PII) such as phone numbers and email addresses must be encrypted at rest (AES-256).
- Every lead interaction must be linked to a verifiable `ConsentLog`.
- Implement `AuditLog` records for critical changes (role assignment, deletion, export).

---

## Coding Standards

- **Laravel (`fullstack/`)**:
  - Follow PSR-12 and Laravel best practices.
  - Keep Controllers thin; place business logic in `app/Services/` (e.g., `AIService`, `DuitkuService`, `ComplianceService`).
  - Use Form Requests for validation.
- **Python (`api/`)**:
  - Follow PEP 8 and use strict type hints with Pydantic v2 schemas (`app/models/`).
  - Always use `async`/`await` for asynchronous I/O and external LLM calls.
  - Organize endpoints under `app/api/v1/`.
- **Node.js (`wa-service/`)**:
  - TypeScript strict mode.
  - Implement random typing jitter and delay before dispatching messages to protect against WhatsApp anti-spam bans.

---

## Related Documentation

- [Documentation Hub](docs/README.md)
- [System Architecture & Flows](docs/01-architecture-and-flows.md)
- [Installation & Environment Reference](docs/02-installation-and-setup.md)
- [Database Schema & ERD](docs/03-database-schema.md)
- [API & Webhook Specifications](docs/07-api-and-webhooks.md)
- [Security & Compliance](docs/08-security-compliance-and-ops.md)
