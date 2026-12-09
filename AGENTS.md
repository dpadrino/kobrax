# Reglas de Ingeniería — Core Bancario & Cobranza Multi-Gremio

Estas instrucciones aplican a cualquier agente de IA o desarrollador que trabaje en `/Users/darwinpadrino/project/sub-projects/coreBancario`.

---

## 1. Principios No Negociables

- **Multi-Tenancy estricto:** Todo dato operativo, credencial bancaria (`bank_connections`), token de Meta WhatsApp, cartera de deuda y movimiento de Bóveda debe estar aislado por `tenant_id`.
- **Authenology nunca toca el dinero:** La Bóveda Bancaria se conecta directamente a las cuentas recaudadoras del gremio cliente. El dinero fluye 100% directo entre el agremiado y el cliente.
- **Ollama interpreta, Laravel decide:** La IA local (`Ollama`) solo clasifica intenciones y extrae datos estructurados (JSON) de mensajes libres o captures. **Nunca** calcula saldos, **nunca** aplica tasas BCV y **nunca** aprueba pagos. Toda lógica financiera es 100% determinística en el Core API.
- **Precisión financiera e idempotencia:** Usar `bcmath` en PHP y `numeric(18,2)` en PostgreSQL. Toda conciliación bancaria debe ejecutarse dentro de transacciones con bloqueo (`lockForUpdate`) e idempotencia estricta (una referencia bancaria nunca puede conciliarse dos veces).
- **Convención de nombres:** `snake_case` estricto en columnas de base de datos, variables de entorno y archivos subidos.
- **Seguridad:** Cifrado `AES-256` en reposo para credenciales bancarias/Meta, `TLS 1.3` en tránsito, validación *fail-closed* por lista blanca de IPs bancarias y verificación criptográfica de webhooks (`HMAC-SHA256` / `X-Hub-Signature-256`).
- **Política de retención de 60 días:** Alineada con la ventana de consulta bancaria de 60 días (Banplus y Banco Plaza). Purga automática de archivos Excel/CSV y captures de WhatsApp tras 60 días; sesiones de chat IA con TTL de 24–72 horas.

---

## 2. Stack Tecnológico Acordado

- **Backend / Core API:** **PHP 8.3 + Laravel 13 + Laravel Octane (FrankenPHP)** + Sanctum + Spatie Permissions + `bcmath` + DomPDF.
  - *Nota:* **No usar Laravel Rust (`v0.x` beta)** para el lanzamiento inicial; priorizar reutilización de integraciones bancarias ya probadas en `apimiranda` y estabilidad productiva.
- **Base de Datos y Colas:** **PostgreSQL 16** + **Redis + Laravel Horizon / Supervisor** (indispensable para envíos masivos controlados y ejecución asíncrona de Ollama sin bloquear webhooks).
- **Frontend Web Backoffice:** **Vue 3 + Vite + TailwindCSS** (SPA responsive para Consola SuperAdmin de Authenology y Portal del Gremio Suscriptor).
  - *Nota:* **No construir app móvil nativa (Android/iOS)**; WhatsApp es la interfaz móvil universal del agremiado.
- **IA Local y OCR:** **Ollama** (`qwen2.5:3b` / `qwen2.5:7b`) + **Tesseract OCR** en servidores de Authenology C.A.
- **Canal WhatsApp:** **Meta WhatsApp Cloud API Oficial** (conexión directa, sin intermediarios SaaS ni herramientas no oficiales como Evolution API en producción).

---

## 3. Repositorios de Referencia Local (Solo Lectura / Referencia)

- **Backend de referencia (`apimiranda`):** `/Users/darwinpadrino/project/sub-projects/mirandaProjects/apimiranda`
  - Contiene la implementación operativa de `BankCore` (Banplus `0174` y Banco Plaza `0138`), `BcvScraperService`, `SatLocalLlmAnalyzerService` (Ollama) y `Gremial`.
- **Frontend de referencia (`granja-admin`):** `/Users/darwinpadrino/project/sub-projects/laGranja/granja-admin`
  - Usar como *boilerplate* para crear un **repositorio nuevo e independiente** para el backoffice SaaS de Authenology. **No mantenerlo como rama permanente** de `granja-admin`.
