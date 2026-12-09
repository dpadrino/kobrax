# Kobrax — Core Bancario & Cobranza Inteligente (Authenology C.A.)

**Kobrax** es la plataforma SaaS Multi-Tenant alojada en los servidores de **Authenology C.A.** para automatizar la cobranza de gremios, colegios profesionales, cámaras y asociaciones mediante **WhatsApp Business Oficial (Meta Cloud API)**, **IA Local (Ollama)** y conciliación en tiempo real contra **Bóveda Bancaria** (Banplus `0174` y Banco Plaza `0138`).

## Principio Fundamental
> **Authenology C.A. nunca toca el dinero.** La Bóveda Bancaria se configura directamente sobre las cuentas recaudadoras titularidad de cada gremio cliente. Los pagos fluyen 100% directo entre el agremiado y la cuenta del cliente.

## Autor y Contacto
- **Darwin Padrino** · Email: `drinowar@gmail.com` · Tel.: `+58 4126165227`

---

## Índice del Proyecto

- [AGENTS.md](AGENTS.md) — Reglas de ingeniería, stack tecnológico y principios no negociables para sesiones de IA.
- [GEMINI.md](GEMINI.md) — Referencia rápida de contexto y proyectos relacionados.
- [docs/ARQUITECTURA_Y_DECISIONES.md](docs/ARQUITECTURA_Y_DECISIONES.md) — Decisiones estratégicas, modelo comercial (fee 1.5%–2.5%), capacidades bancarias, política de retención de 60 días y agenda de reunión.
- [docs/PLAN_DE_EJECUCION.md](docs/PLAN_DE_EJECUCION.md) — Plan de ejecución paso a paso por fases (checklist operativo desde Fase 0 hasta despliegue en producción).
- [propuesta-authenology/Propuesta_Cobranza_Inteligente_Authenology.pdf](propuesta-authenology/Propuesta_Cobranza_Inteligente_Authenology.pdf) — Propuesta ejecutiva formal en PDF (**11 páginas tamaño Carta**, lista para impresión y presentación a Authenology C.A.).
- [propuesta-authenology/generate_proposal.php](propuesta-authenology/generate_proposal.php) — Script PHP (DomPDF) para regenerar o ajustar el PDF tras la reunión.

---

## Cómo regenerar el PDF de la propuesta

```bash
php /Users/darwinpadrino/project/sub-projects/coreBancario/propuesta-authenology/generate_proposal.php
```

---

## Próximos Pasos (Post-Reunión 08/12/2026)

1. Acordar el esquema de alianza comercial y el porcentaje definitivo del **fee por cobranza efectiva** (rango 1.5% – 2.5%).
2. Validar recursos de servidor en **Authenology C.A.** (CPU/RAM/Disco para Core API, PostgreSQL, Redis y Ollama).
3. Crear los dos repositorios independientes limpios:
   - **Backend Core API Multi-Tenant** (derivado de la arquitectura probada de `apimiranda`).
   - **Frontend Backoffice SaaS** (derivado del boilerplate de `granja-admin`, sin ramas permanentes).
4. Seleccionar el primer gremio piloto y tramitar su cuenta **Meta WhatsApp Cloud API** + credenciales bancarias.
5. Habilitar el acceso a **cuotas de IA corporativas** para cumplir el cronograma MVP de **4 a 6 semanas**.

---

## Skills de Ingeniería y Operación

Las siguientes skills globales en `~/.gemini/skills/` estandarizan el desarrollo, seguridad, despliegue y operación comercial del ecosistema:

- `fintech-cobranza-ledger` — Libro mayor inmutable, conciliación a 3 vías (Banplus `0174` / Banco Plaza `0138`), `bcmath`/`numeric(18,2)`, idempotencia y tasa BCV.
- `whatsapp-meta-ollama-bot` — Meta WhatsApp Cloud API Oficial, webhooks `< 200ms`, colas Redis/Horizon, máquina de estados y contrato *"Ollama interpreta, Laravel decide"*.
- `saas-multitenant-billing` — Multi-tenancy estricto, enfoque API-First (`/api/v1`), API Keys con *scopes*, facturación del fee (`1.5%–2.5%`) y auto-cobro recurrente.
- `fintech-security-vps-deploy` — Seguridad grado bancario (`AES-256`, `TLS 1.3`, *fail-closed*), gestión de dominios/DNS y despliegue en VPS de Authenology.
- `gremios-sales-onboarding` — Argumentario comercial, simulador de fee/ROI y checklist de *onboarding* (Meta + Bóveda Bancaria).

---

## Estructura del Repositorio

```text
kobrax-platform/
├── backend/                # Core API (PHP 8.3 + Laravel 13 + Domains: Tenancy, Ledger, Banking, WhatsApp, Billing)
├── frontend/               # Backoffice SPA (Vue 3 + TypeScript + Vite + TailwindCSS + Pinia)
├── infra/                  # Docker Compose demo (PostgreSQL 16, Redis, Ollama), Caddyfile TLS 1.3 y scripts
├── docs/                   # Arquitectura y decisiones estratégicas
└── propuesta-authenology/  # Propuesta ejecutiva PDF y script generador
```

### Arranque Local Rápido

```bash
# Backend Core API
cd backend && php artisan serve

# Frontend Backoffice SPA
cd frontend && npm run dev
```
