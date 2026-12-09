# Arquitectura y Decisiones Estratégicas

Registro consolidado de las definiciones técnicas, financieras y comerciales acordadas para presentar a **Authenology C.A.**

---

## 1. Modelo de Negocio en Dos Capas

1. **Capa 1 — Servicio Base (Cobranza Automatizada e Integración):**
   - Alojado en servidores de **Authenology C.A.**
   - **La cobranza NO requiere firma electrónica.**
   - Incluye: ingesta de deuda (Excel/CSV o API REST), campañas masivas por WhatsApp Oficial, asistente IA local (Ollama), conciliación en tiempo real contra Bóveda Bancaria y entrega de recibo estándar en PDF.
2. **Capa 2 — Módulo Opcional (Cross-Sell Core de Authenology):**
   - Al quedar solvente el agremiado tras la conciliación en Bóveda, el sistema puede emitir y enviar automáticamente por WhatsApp la **Constancia de Solvencia firmada electrónicamente por Authenology C.A.** con verificación QR.

---

## 2. Modelo Comercial (Cuota de Participación / Fee)

- **Fee por Cobranza Efectiva:** **1.5% a 2.5%** sobre cada cobranza efectivamente conciliada en la Bóveda Bancaria (tarifa mínima sugerida de **$0.35 USD** en cuotas de bajo monto). El gremio solo paga fee cuando efectivamente cobra.
- **Suscripción Base Mensual:** Renta fija escalonada según plan (*Esencial Excel/CSV*, *Profesional API + Bóveda*, *Federación / Enterprise*).
- **Consumo WhatsApp Meta (Venezuela / Resto de Latinoamérica):**
  - Mensajes entrantes del agremiado: **$0.00** (100% gratis).
  - Mensajes de servicio (ventana 24h): primeros **1,000 gratis/mes**, luego **$0.0113 USD**.
  - Plantillas de cobranza (`UTILITY`): **$0.0113 USD** por mensaje entregado.
  - Plantillas de Marketing: **$0.0740 USD** por mensaje entregado.
  - IA local (`Ollama`): **$0.00** por tokens.

---

## 3. Capacidades Bancarias Soportadas (Bóveda Bancaria)

### Banplus Banco Universal (Código `0174`)
- **Pago Móvil P2C / P2P:** Validación y notificaciones push (Webhook) en tiempo real.
- **Transferencias:** Verificación y notificación push (`TRF`).
- **Estado de Cuenta:** Consulta automatizada de movimientos (**hasta 60 días**).
- **Cobro C2P:** Soportado por Banplus; debe solicitarse la activación del servicio al momento de la contratación bancaria.

### Banco Plaza, Banco Universal (Código `0138`)
- **Cobro en Línea C2P:** Débito directo con clave dinámica OTP/SMS, catálogo de bancos y reversos C2P.
- **Débito Inmediato (Debin / CCE):** Cobro interbancario.
- **Pago Móvil P2P / P2C y Transferencias:** Comprobación + Webhooks Push en tiempo real (`HMAC-SHA256` + `api-key` + idempotencia por `id_ope_se`).
- **Saldos y Movimientos:** Consulta directa (**ventana recomendada de 60 días**) y emisión opcional P2P/CCE.

---

## 4. Arquitectura del Bot WhatsApp + IA Local (Ollama) y Flujo Operativo

### Stack Tecnológico del Bot
- **Canal y Mensajería:** Meta WhatsApp Cloud API Oficial (Graph API v21+), plantillas `UTILITY`, mensajes interactivos (botones/listas) y envío de documentos PDF.
- **Recepción y Seguridad:** Webhooks HTTPS en Laravel 13 (Octane / FrankenPHP) con verificación criptográfica `X-Hub-Signature-256` y respuesta asíncrona (`< 200ms`).
- **Orquestación y Colas:** Redis + Laravel Horizon / Supervisor para despacho masivo con *rate-limiting* controlado y reintentos automáticos.
- **Motor Conversacional:** Máquina de estados determinística en PHP/Laravel respaldada en Redis (sesiones con TTL de 24 a 72 horas). **No requiere formularios complejos (*WhatsApp Flows*) en Fase 1**; opera con botones interactivos nativos y chat guiado.
- **IA Local y OCR:** Ollama (`qwen2.5:3b` / `qwen2.5:7b`) + Tesseract OCR en servidores de Authenology C.A.
- **Comprobantes:** DomPDF para Recibos de Pago y puente opcional al servicio de Firma Electrónica de Authenology para Solvencias.

### Finalidad y Utilidad de Ollama Local
- **Clasificación de intención:** Interpreta mensajes en lenguaje natural y los traduce a acciones concretas (`CONSULTAR_SALDO`, `REPORTAR_PAGO`, `SOLICITAR_SOLVENCIA`).
- **Extracción estructurada:** Limpia reportes de pago en texto libre o texto extraído de captures por Tesseract OCR y devuelve un JSON estructurado (`banco_origen`, `referencia`, `monto`).
- **Reducción de carga administrativa:** Resuelve consultas repetitivas automáticamente.
- **Regla de seguridad financiera (*"Ollama interpreta, Laravel decide"*):** Ollama **nunca** calcula saldos, **nunca** aplica tasas BCV ni aprueba pagos. El Core API en Laravel valida determinísticamente contra la Bóveda Bancaria (`bcmath` + `lockForUpdate`).
- **Ventajas:** Costo `$0` por token, privacidad bancaria total (ningún dato sale de Authenology) y monetización de infraestructura propia.

### Flujo Operativo End-to-End (5 Etapas)
1. **Backoffice Web (Carga de Data):** El gremio monta la cartera de morosos vía **Excel / CSV** (o API REST), valida teléfonos/montos y lanza la campaña.
2. **Core API + Redis → Meta Cloud API:** Despacho controlado de plantillas `UTILITY` con botones interactivos.
3. **Interacción del Agremiado → Webhook HTTPS:** Respuesta por botón, texto libre, capture o C2P notificada al servidor vía Webhook verificado.
4. **Ollama + Bóveda Bancaria:** Extracción JSON (si aplica) y validación real de fondos en Banplus / Banco Plaza.
5. **Cierre Dual:**
   - **WhatsApp:** Envío automático del **Comprobante de Pago** o **Solvencia PDF** al agremiado.
   - **Backoffice Web:** Consulta de **indicadores diarios de gestión y alcance**, descarga de listados de transacciones en **PDF o Excel** y reenvío/emisión documental.

### Requisitos de Puesta en Marcha en Meta
1. Cuenta **Meta Business Manager** verificada.
2. **Número telefónico dedicado** limpio (sin app personal de WhatsApp activa).
3. **Tarjeta internacional** en Meta para el consumo directo (`~$0.0113 USD/aviso`).
4. Aprobación de **2 a 3 plantillas `UTILITY`** en el panel de Meta.

---

## 5. Perfil Técnico Requerido y Habilitadores de Velocidad

No se requiere equipo de desarrollo móvil ni científicos de datos; el proyecto se ejecuta con **3 perfiles**:
1. **Arquitecto / Desarrollador Backend Senior (PHP 8.3 / Laravel 13):** Bot WhatsApp, Meta Cloud API, `BankCore` multi-tenant, colas Redis/Horizon, Ollama/OCR y seguridad financiera (`bcmath`, `lockForUpdate`).
2. **Desarrollador Frontend (Vue 3 / Vite / TailwindCSS):** Consola SuperAdmin y Portal del Gremio (carga Excel/CSV, campañas, KPIs diarios, listados PDF/Excel y emisión documental).
3. **Especialista DevOps / Infraestructura (Equipo Authenology C.A.):** Servidores Linux, FrankenPHP/Nginx, PostgreSQL 16, Redis, TLS 1.3, whitelists bancarias, Ollama y acompañamiento en Meta Business Manager.

- **Habilitador de Velocidad:** Acceso a **Cuotas de Inteligencia Artificial corporativas** para ingeniería de software, pruebas automatizadas y documentación durante la fase de construcción, garantizando el lanzamiento del MVP en **4 a 6 semanas**.

---

## 6. Política de Retención de Datos (60 Días)

Alineada con la ventana histórica de **60 días** sugerida por Banplus y Banco Plaza:

| Tipo de Registro | Retención Activa | Ciclo de Vida |
| :--- | :--- | :--- |
| **Movimientos Bóveda Bancaria** | 60 días en línea | Sincronización activa de 60 días; logs de conciliación exportables y respaldo histórico 12–24 meses según plan. |
| **Archivos Excel / CSV de Deuda** | 60 días | Activos durante la campaña; purga automática del archivo original a los 60 días. |
| **Captures / Imágenes WhatsApp** | 60 días | Purga automática tras conciliación y vencimiento de 60 días. |
| **Sesión Conversacional IA** | 24 a 72 horas | TTL automático en contexto de chat; trazabilidad de estados Meta conservada 6–12 meses. |

---

## 7. Agenda de Reunión con Authenology C.A. (08/12/2026)

**Autor / Contacto:** Darwin Padrino · Email: `drinowar@gmail.com` · Tel.: `+58 4126165227`

1. Definir esquema societario / alianza comercial entre desarrollo e infraestructura Authenology C.A.
2. Acordar porcentaje definitivo del **fee por cobranza efectiva** (rango 1.5% – 2.5%) y planes base.
3. Validar capacidad disponible en servidores de Authenology para Core API, PostgreSQL, Redis y Ollama.
4. Seleccionar el primer gremio piloto y gestionar su cuenta Meta WhatsApp Cloud API + credenciales bancarias.
5. Aprobar cronograma de lanzamiento MVP en **4 a 6 semanas**, habilitando el acceso a **cuotas de IA corporativas** para acelerar el desarrollo.
