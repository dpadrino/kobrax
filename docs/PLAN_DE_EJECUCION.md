# Plan de Ejecución por Fases — Kobrax (Core Bancario & Cobranza Multi-Gremio)

Checklist operativo paso a paso para construir el MVP y llevarlo a producción en **Authenology C.A.**

---

## Estado Actual y Diagnóstico Base

- **Rama activa:** `dev` (vinculada a `origin/dev` en `git@github.com:dpadrino/kobrax.git`, commit base `19a7819`).
- **Entorno local verificado:** `PHP 8.3.22` con `bcmath`, `pdo_pgsql`, `pgsql`, `openssl` y `mbstring` activos; `postgresql@16` (`psql`), `redis-cli` y `Docker 28.4.0` disponibles.
- **Brechas detectadas a resolver en Fase 1:**
  - `phpredis` no está instalado en PHP CLI local → agregar `predis/predis` en `backend/composer.json` como cliente Redis portable.
  - Desalineación de nombre de BD: `infra/docker/docker-compose.demo.yml` define `POSTGRES_DB: core_bancario` mientras `backend/.env.example` usa `DB_DATABASE=kobrax` (con `sqlite` activo por defecto).
  - Paquetes pendientes en `backend/composer.json`: `laravel/sanctum` y `spatie/laravel-permission`.

---

## Fase 0 — Scaffolding y Repositorio (Completada)

- [x] Estructura base del monorepo (`backend/`, `frontend/`, `infra/`, `docs/`, `propuesta-authenology/`).
- [x] Reglas de ingeniería y arquitectura documentadas (`AGENTS.md`, `GEMINI.md`, `docs/ARQUITECTURA_Y_DECISIONES.md`, `README.md`).
- [x] Repositorio inicializado, vinculado a `git@github.com:dpadrino/kobrax.git` en `main` y `dev`.

---

## Fase 1 — Fundaciones Core API (`Tenancy` + `Ledger`)

### 1.1 Infraestructura local y dependencias
- [ ] Alinear `POSTGRES_DB=kobrax` en `infra/docker/docker-compose.demo.yml` y configurar `DB_CONNECTION=pgsql`, `DB_DATABASE=kobrax`, `QUEUE_CONNECTION=redis`, `CACHE_STORE=redis` en `backend/.env` y `backend/.env.example`.
- [ ] Levantar/verificar PostgreSQL 16 y Redis en local.
- [ ] Instalar `laravel/sanctum`, `spatie/laravel-permission` y `predis/predis` en `backend/` y publicar sus migraciones/configuraciones.

### 1.2 Dominio `Tenancy` y 3 Carriles de Autenticación
- [ ] Migraciones en `snake_case`: `tenants`, actualización de `users` (`tenant_id`, `is_active`), `api_keys` (prefijos `auth_live_` / `auth_test_`, hash `SHA-256`, `scopes`, `allowed_ips`, `expires_at`), `bank_connections` y `whatsapp_connections` (credenciales cifradas `AES-256`).
- [ ] Implementar `TenantContext` y trait `BelongsToTenant` con Global Scope *fail-closed* en todo modelo operativo.
- [ ] Implementar `ResolveTenantMiddleware` (Carril 1 Sanctum) y `AuthenticateApiKeyMiddleware` (Carril 2 M2M con validación `SHA-256`, `scopes`, expiración e IP).
- [ ] Actualizar `User.php` con `HasApiTokens` y `HasRoles` (roles Spatie: `super_admin`, `admin_gremio`, `tesorero`, `operador_cobranza`, `auditor_solo_lectura`).

### 1.3 Dominio `Ledger` (Libro Mayor Inmutable + Conciliación a 3 Vías)
- [ ] Migraciones PostgreSQL 16 con precisión financiera:
  - `bcv_rates` (`numeric(18,6)`).
  - `debtors` (cédula/RIF, teléfono E.164 `+58...`, `tenant_id`).
  - `import_batches` e `import_rows` (carga en 2 fases Staging → Commit, `expires_at` a 60 días).
  - `debt_items` (`numeric(18,2)`, estados `pendiente|parcial|en_revision|pagada|anulada`, `idempotency_key`).
  - `payment_reports` (reportes WhatsApp/OCR/C2P como sugerencia, `expires_at` a 60 días).
  - `bank_movements` (índice único compuesto `(tenant_id, bank_code, bank_reference)`).
  - `payment_allocations` (*append-only*, sin `DELETE`, con `exchange_rate_bcv`, `amount_ves`, `amount_usd` congelados).
- [ ] Implementar helper `FinancialMath` basado exclusivamente en `bcmath` (escalas 2 y 6).
- [ ] Implementar `AllocatePaymentAction` dentro de `DB::transaction()` + `->lockForUpdate()`, congelando tasa BCV y calculando el fee (`1.5%–2.5%`, mínimo `$0.35 USD`).

### 1.4 Endpoints base `/api/v1` y Seeder piloto
- [ ] Rutas `/api/v1/auth/login`, `/api/v1/auth/logout`, `/api/v1/auth/me` y `/api/v1/api-keys` (creación/revocación).
- [ ] Endpoints base de deudores, deudas e importación Excel/CSV en 2 fases (Staging → Commit).
- [ ] Seeder de roles + 1 gremio piloto (`Colegio Piloto Demo`) con tasa BCV, agremiados y deudas de prueba.

### 1.5 Verificación automatizada (PHPUnit sobre PostgreSQL 16)
- [ ] `php artisan migrate:fresh --seed` limpio sobre PostgreSQL 16.
- [ ] Tests de aislamiento multi-tenant, RBAC, API Keys con `scopes`, precisión `bcmath`, e idempotencia/concurrencia en `AllocatePaymentAction`.

---

## Fase 2 — Dominio `Banking`: Bóveda Bancaria Multi-Tenant + Tasa BCV

- [ ] **2.1 Contrato y Sandbox:** Definir `BankGatewayInterface` y driver `Sandbox` para pruebas locales sin credenciales reales.
- [ ] **2.2 Driver Banplus (`0174`):** Portar desde `apimiranda` al modelo multi-tenant (P2C/P2P, TRF, consulta estado de cuenta 60 días, C2P y webhook push con IP whitelist *fail-closed*).
- [ ] **2.3 Driver Banco Plaza (`0138`):** Portar desde `apimiranda` al modelo multi-tenant (C2P OTP/SMS, Debin/CCE, P2P/P2C/TRF, consulta saldos/movimientos 60 días y webhook push `HMAC-SHA256` + `api-key` + idempotencia `id_ope_se`).
- [ ] **2.4 Tasa BCV:** Portar `BcvScraperService` desde `apimiranda` y programar job diario determinístico en `bcv_rates`.
- [ ] **2.5 Conciliación:** Matching automático exacto y **Mesa de Conciliación Manual Asistida** (`reconciled_by`, `reconciled_at`, `reconciliation_notes`).

---

## Fase 3 — Dominio `WhatsApp` + `Ollama` + Colas Redis/Horizon

- [ ] **3.1 Webhook Meta Cloud API:** Endpoint `/api/v1/webhooks/whatsapp/{tenant_slug}`, verificación `X-Hub-Signature-256` y respuesta asíncrona `< 200ms`.
- [ ] **3.2 Colas Redis + Laravel Horizon:** Colas dedicadas `whatsapp_inbound`, `whatsapp_outbound` (con *rate-limiting*), `ai_ocr` y `banking`.
- [ ] **3.3 Máquina de estados determinística:** Motor conversacional en PHP respaldado en Redis (TTL 24–72h), plantillas `UTILITY` y botones interactivos.
- [ ] **3.4 Tesseract OCR + Ollama (`qwen2.5:3b` / `qwen2.5:7b`):** Clasificación de intención y extracción JSON bajo la regla *"Ollama interpreta, Laravel decide"*.
- [ ] **3.5 Campañas y comprobantes:** Despacho masivo controlado, generación de Recibo de Pago PDF (`DomPDF`) y puente opcional de Constancia de Solvencia firmada electrónicamente por Authenology.

---

## Fase 4 — Dominio `Billing` + Backoffice SPA (`frontend/` Vue 3)

- [ ] **4.1 Facturación SaaS y Auto-Cobro:** Cálculo mensual (suscripción base + fee `1.5%–2.5%` mín. `$0.35 USD`), auto-cobro recurrente, estados (`trial`, `active`, `past_due`, `grace`, `suspended`) y flujo de *dunning*.
- [ ] **4.2 Webhooks Salientes (Carril 3):** Emisión de eventos (`payment.reconciled`, `solvency.issued`) firmados con `X-Authenology-Signature` (`HMAC-SHA256`) y reintentos en Horizon.
- [ ] **4.3 Integración Backoffice Vue 3:** Conectar `DashboardView`, `DebtsView`, `CampaignsView`, `ReconciliationView`, `DocumentsView` y `SettingsView` a `/api/v1` (incluyendo exportación PDF/Excel).

---

## Fase 5 — Hardening, Retención (60 Días) y Despliegue VPS Authenology

- [ ] **5.1 Política de retención (60 días):** Jobs programados de purga automática para Excel/CSV y captures WhatsApp a los 60 días; TTL 24–72h en sesiones IA.
- [ ] **5.2 Seguridad y rendimiento:** Laravel Octane (FrankenPHP), `TLS 1.3`, *rate-limiting* por `tenant_id`/token en Redis, auditoría y checklist de despliegue VPS.
- [ ] **5.3 Documentación y piloto:** Especificación OpenAPI 3.1, suite E2E completa y puesta en marcha con el primer gremio piloto.

---

## Criterio de Seguimiento

- Cada sub-paso completado y verificado se marca `- [x]` en este archivo.
- Todo trabajo se desarrolla en `dev` con commits atómicos por bloque funcional antes de integrar a `main`.
