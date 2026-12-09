<?php

declare(strict_types=1);

require '/Users/darwinpadrino/project/sub-projects/mirandaProjects/apimiranda/vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'DejaVu Sans');
$options->set('isHtml5ParserEnabled', true);
$options->set('isPhpEnabled', true);
$options->set('isRemoteEnabled', false);

$dompdf = new Dompdf($options);
$dompdf->setPaper('letter', 'portrait');

$html = <<<'HTML'
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Propuesta de Proyecto Estratégico - Authenology C.A.</title>
<style>
    @page {
        margin: 16mm 15mm 18mm 15mm;
    }
    @page :first {
        margin: 14mm 15mm 14mm 15mm;
    }
    * {
        box-sizing: border-box;
    }
    body {
        font-family: "DejaVu Sans", sans-serif;
        font-size: 9pt;
        line-height: 1.42;
        color: #1E293B;
        margin: 0;
        padding: 0;
    }
    code {
        font-family: "DejaVu Sans Mono", monospace;
        font-size: 8pt;
        background-color: #F1F5F9;
        color: #0F2744;
        padding: 1px 3px;
    }

    /* ==================== PORTADA (PRINT-FRIENDLY) ==================== */
    .cover-top-bar {
        height: 5px;
        background-color: #0F2744;
        margin-bottom: 3px;
    }
    .cover-top-accent {
        height: 2px;
        background-color: #0D9488;
        margin-bottom: 22px;
    }
    .cover-kicker {
        font-size: 9pt;
        letter-spacing: 1.6px;
        text-transform: uppercase;
        color: #0D9488;
        font-weight: bold;
        margin-bottom: 10px;
    }
    .cover-title {
        font-size: 22pt;
        font-weight: bold;
        line-height: 1.22;
        color: #0F2744;
        margin: 0 0 14px 0;
    }
    .cover-subtitle {
        font-size: 10.5pt;
        line-height: 1.48;
        color: #334155;
        margin: 0 0 22px 0;
    }
    .cover-box {
        background-color: #F8FAFC;
        border: 1px solid #CBD5E1;
        border-left: 4px solid #0D9488;
        padding: 13px 16px;
        margin-bottom: 18px;
    }
    .cover-box-title {
        font-size: 8.5pt;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #0D9488;
        font-weight: bold;
        margin-bottom: 6px;
    }
    .cover-box p {
        margin: 0;
        font-size: 9pt;
        color: #1E293B;
        line-height: 1.45;
    }
    table.pillars {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 22px;
    }
    table.pillars td.pillar-card {
        width: 32%;
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-top: 3px solid #0D9488;
        padding: 10px 10px;
        vertical-align: top;
    }
    table.pillars td.pillar-spacer {
        width: 2%;
        border: none;
        background: transparent;
    }
    .pillar-title {
        font-size: 9pt;
        font-weight: bold;
        color: #0F2744;
        margin-bottom: 4px;
    }
    .pillar-desc {
        font-size: 8pt;
        color: #475569;
        line-height: 1.35;
    }
    .cover-meta {
        margin-top: 20px;
        border-top: 1.5px solid #0F2744;
        padding-top: 12px;
    }
    .cover-meta table {
        width: 100%;
        border-collapse: collapse;
    }
    .cover-meta td {
        padding: 4px 0;
        font-size: 8.8pt;
        color: #334155;
        vertical-align: top;
    }
    .cover-meta td.label {
        color: #0F2744;
        font-weight: bold;
        width: 28%;
    }

    /* ==================== ENCABEZADOS Y TEXTO ==================== */
    .page-break {
        page-break-before: always;
    }
    .section-header {
        border-bottom: 2px solid #0F2744;
        padding-bottom: 5px;
        margin-bottom: 10px;
        margin-top: 2px;
    }
    .section-num {
        font-size: 8pt;
        font-weight: bold;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #0D9488;
        display: block;
        margin-bottom: 2px;
    }
    h1 {
        font-size: 14pt;
        color: #0F2744;
        margin: 0;
        line-height: 1.22;
    }
    h2 {
        font-size: 10.5pt;
        color: #0F2744;
        margin: 11px 0 5px 0;
        border-left: 3px solid #0D9488;
        padding-left: 8px;
    }
    p {
        margin: 0 0 8px 0;
        text-align: left;
    }
    ul {
        margin: 3px 0 8px 0;
        padding-left: 17px;
    }
    li {
        margin-bottom: 3.5px;
    }

    /* ==================== TARJETAS Y CALLOUTS ==================== */
    .callout {
        background-color: #F0FDFA;
        border: 1px solid #99F6E4;
        border-left: 4px solid #0D9488;
        padding: 9px 11px;
        margin: 8px 0 10px 0;
        page-break-inside: avoid;
    }
    .callout-navy {
        background-color: #F8FAFC;
        border: 1px solid #CBD5E1;
        border-left: 4px solid #0F2744;
        padding: 9px 11px;
        margin: 8px 0 10px 0;
        page-break-inside: avoid;
    }
    .callout-title {
        font-weight: bold;
        color: #0F2744;
        font-size: 9pt;
        margin-bottom: 3px;
    }

    /* ==================== TABLAS EDITORIALES ==================== */
    table.data-table {
        width: 100%;
        border-collapse: collapse;
        margin: 6px 0 10px 0;
        font-size: 8.3pt;
        page-break-inside: avoid;
    }
    table.data-table th {
        background-color: #F1F5F9;
        color: #0F2744;
        text-align: left;
        padding: 6px 7px;
        font-weight: bold;
        border: 1px solid #CBD5E1;
        border-bottom: 2px solid #0F2744;
    }
    table.data-table td {
        padding: 5.5px 7px;
        border: 1px solid #CBD5E1;
        vertical-align: top;
    }
    table.data-table tr:nth-child(even) td {
        background-color: #F8FAFC;
    }

    table.data-table.compact td,
    table.data-table.compact th {
        padding: 4px 6px;
        font-size: 8pt;
        line-height: 1.32;
    }
    /* Grid de 2 columnas alineado a márgenes */
    table.two-col {
        width: 100%;
        border-collapse: collapse;
        margin: 6px 0 8px 0;
        page-break-inside: avoid;
    }
    table.two-col td.col-card {
        width: 49%;
        background-color: #F8FAFC;
        border: 1px solid #CBD5E1;
        padding: 7px 9px;
        vertical-align: top;
        font-size: 8.2pt;
        line-height: 1.34;
    }
    table.two-col td.col-spacer {
        width: 2%;
        border: none;
        background: transparent;
    }
    table.two-col ul {
        margin: 2px 0 0 0;
        padding-left: 14px;
    }
    table.two-col li {
        margin-bottom: 2px;
    }
    .card-title {
        font-weight: bold;
        color: #0F2744;
        font-size: 9pt;
        margin-bottom: 5px;
        border-bottom: 1px solid #CBD5E1;
        padding-bottom: 3px;
    }

    .badge {
        display: inline-block;
        padding: 1.5px 5px;
        font-size: 7pt;
        font-weight: bold;
        border-radius: 2px;
        background-color: #CCFBF1;
        color: #0F766E;
    }
    .badge-navy {
        background-color: #E2E8F0;
        color: #0F2744;
    }

    .step-row {
        background-color: #F8FAFC;
        border: 1px solid #E2E8F0;
        border-left: 3px solid #0D9488;
        padding: 7px 10px;
        margin-bottom: 6px;
        page-break-inside: avoid;
    }
    .step-num {
        font-weight: bold;
        color: #0D9488;
    }

    /* Diagrama de flujo operativo */
    .flow-box {
        background-color: #F8FAFC;
        border: 1px solid #CBD5E1;
        border-left: 4px solid #0F2744;
        padding: 6px 10px;
        font-size: 8.1pt;
        line-height: 1.34;
        page-break-inside: avoid;
    }
    .flow-box-teal {
        background-color: #F0FDFA;
        border-color: #99F6E4;
        border-left-color: #0D9488;
    }
    .flow-step-title {
        font-weight: bold;
        color: #0F2744;
        font-size: 8.5pt;
        margin-bottom: 2px;
    }
    .flow-arrow {
        text-align: center;
        font-size: 10pt;
        font-weight: bold;
        color: #0D9488;
        line-height: 1;
        margin: 2px 0;
    }
</style>
</head>
<body>

<!-- ==================== PÁGINA 1: PORTADA ==================== -->
<div class="cover-top-bar"></div>
<div class="cover-top-accent"></div>

<div class="cover-kicker">Propuesta de Proyecto Estratégico</div>
<div class="cover-title">Plataforma SaaS de Cobranza Inteligente, Bóveda Bancaria e Integración WhatsApp + IA para Gremios</div>
<div class="cover-subtitle">
    Alianza tecnológica para monetizar la infraestructura de cómputo de Authenology C.A., automatizar la recaudación gremial en Venezuela y habilitar un canal directo de cobranza por WhatsApp con conciliación bancaria en tiempo real.
</div>

<div class="cover-box">
    <div class="cover-box-title">Resumen Ejecutivo para Junta Directiva</div>
    <p>
        Esta propuesta plantea construir y operar una plataforma multi-gremio alojada en los servidores de <strong>Authenology C.A.</strong>, reutilizando la arquitectura probada de Bóveda Bancaria (Banplus y Banco Plaza), IA local (Ollama) y WhatsApp Business Oficial (Meta Cloud API). El gremio suscriptor cobra directamente en sus propias cuentas bancarias —<strong>Authenology nunca toca el dinero</strong>— y paga una cuota mensual base más un <strong>fee por cobranza efectivamente conciliada</strong>, abriendo además la puerta natural al módulo opcional de <strong>Solvencias con Firma Electrónica</strong>.
    </p>
</div>

<table class="pillars">
    <tr>
        <td class="pillar-card">
            <div class="pillar-title">0% Intermediación</div>
            <div class="pillar-desc">El dinero fluye directo del agremiado a la cuenta bancaria del gremio. Cero custodia de fondos de terceros.</div>
        </td>
        <td class="pillar-spacer"></td>
        <td class="pillar-card">
            <div class="pillar-title">IA Local ($0 / token)</div>
            <div class="pillar-desc">Ollama + Tesseract OCR en servidores de Authenology. La IA interpreta mensajes; el Core valida en banco.</div>
        </td>
        <td class="pillar-spacer"></td>
        <td class="pillar-card">
            <div class="pillar-title">WhatsApp Oficial Meta</div>
            <div class="pillar-desc">Conexión directa vía Meta Cloud API con botones interactivos, sin riesgo de bloqueo ni licencias intermediarias.</div>
        </td>
    </tr>
</table>

<div class="cover-meta">
    <table>
        <tr>
            <td class="label">Dirigido a:</td>
            <td>Dirección Ejecutiva y Técnica — <strong>Authenology C.A.</strong></td>
        </tr>
        <tr>
            <td class="label">Autor / Contacto:</td>
            <td><strong>Darwin Padrino</strong> · Email: drinowar@gmail.com · Tel.: +58 4126165227</td>
        </tr>
        <tr>
            <td class="label">Fecha de presentación:</td>
            <td>07 de diciembre de 2026 (Reunión de trabajo: 08 de diciembre de 2026)</td>
        </tr>
        <tr>
            <td class="label">Modelo de negocio:</td>
            <td>SaaS Multi-Gremio (Suscripción Base + Fee por Cobranza Efectiva + Add-on Firma Electrónica)</td>
        </tr>
        <tr>
            <td class="label">Infraestructura base:</td>
            <td>Servidores Authenology C.A. · Core API Laravel 13 · Bóveda Bancaria · Ollama IA · Meta Cloud API</td>
        </tr>
    </table>
</div>

<!-- ==================== PÁGINA 2: SECCIONES 01 Y 02 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 01</span>
    <h1>Propuesta de Valor y Por Qué Conviene a Authenology C.A.</h1>
</div>

<p>
    El negocio principal de <strong>Authenology C.A.</strong> es la certificación y firma electrónica de documentos. Sin embargo, en el mercado gremial y corporativo venezolano, muchos colegios profesionales, cámaras y asociaciones posponen la firma digital porque la perciben como un gasto operativo, mientras enfrentan un dolor inmediato y urgente: <strong>alta morosidad, cobranza manual lenta y conciliación bancaria artesanal</strong>.
</p>

<div class="callout" style="padding: 7px 10px; margin: 6px 0 8px 0;">
    <div class="callout-title">Principio Estratégico: La Cobranza NO Requiere Firma Electrónica</div>
    Un recordatorio de deuda, un estado de cuenta informativo o una confirmación de Pago Móvil por WhatsApp no necesitan firma electrónica. Al separar la <strong>Capa 1 (Cobranza Automatizada e Integración)</strong> de la <strong>Capa 2 (Firma Electrónica Opcional de Solvencias)</strong>, Authenology elimina la fricción de entrada y convierte su capacidad de cómputo en ingresos recurrentes.
</div>

<h2>Beneficios directos para Authenology C.A.</h2>
<ul style="font-size: 8.5pt; line-height: 1.36; margin-bottom: 6px;">
    <li><strong>Monetización de infraestructura existente:</strong> Alojar el Core API multi-gremio, la Bóveda Bancaria y la IA local (Ollama) en servidores de Authenology convierte capacidad de cómputo ya disponible en ingresos mensuales recurrentes (SaaS), con costo $0 por tokens de IA.</li>
    <li><strong>Venta rápida orientada a flujo de caja:</strong> Para la Junta Directiva de cualquier gremio, contratar una plataforma que recupera cartera vencida se aprueba mucho más rápido que un proyecto documental, porque <strong>el servicio se paga solo con lo que recauda</strong>.</li>
    <li><strong>Puente natural (Cross-Sell) hacia Firma Electrónica:</strong> Una vez que el gremio está conectado para cobrar y conciliar sus bancos, activar el módulo opcional para emitir la <strong>Constancia de Solvencia firmada electrónicamente</strong> al quedar al día es una venta directa y sin fricción técnica.</li>
    <li><strong>Cero intermediación financiera:</strong> Authenology provee la tecnología de integración y conciliación; el dinero va directo del agremiado a la cuenta bancaria del gremio.</li>
</ul>

<div class="section-header" style="margin-top: 8px; margin-bottom: 6px;">
    <span class="section-num">Sección 02</span>
    <h1>El Problema que Resolvemos</h1>
</div>

<table class="two-col">
    <tr>
        <td class="col-card">
            <div class="card-title">Realidad Actual de los Gremios</div>
            <ul>
                <li><strong>Baja efectividad del correo:</strong> Los avisos de cobro por email tienen tasas de apertura inferiores al 20% y terminan en spam.</li>
                <li><strong>Conciliación manual lenta:</strong> El personal pierde horas revisando capturas de pantalla y buscando referencias en estados de cuenta.</li>
                <li><strong>Riesgo de fraude:</strong> Comprobantes o captures editados que se aprueban sin verificación bancaria en tiempo real.</li>
                <li><strong>Barrera técnica:</strong> Integrar APIs bancarias (Banplus, Banco Plaza) y WhatsApp Oficial requiere ingeniería especializada.</li>
            </ul>
        </td>
        <td class="col-spacer"></td>
        <td class="col-card">
            <div class="card-title">Nuestra Solución Automatizada</div>
            <ul>
                <li><strong>Canal de máxima lectura:</strong> Cobranza proactiva por WhatsApp con botones interactivos y apertura superior al 85%.</li>
                <li><strong>Conciliación en segundos 24/7:</strong> La Bóveda Bancaria valida el abono real en el banco, liquida la deuda y emite el recibo PDF.</li>
                <li><strong>Cero fraude por captures:</strong> Ningún pago se aprueba por una imagen; solo se concilia si el dinero entró a la cuenta del gremio.</li>
                <li><strong>Adopción en días:</strong> El gremio sube un Excel/CSV o conecta su API y empieza a cobrar sin desarrollar infraestructura propia.</li>
            </ul>
        </td>
    </tr>
</table>

<!-- ==================== PÁGINA 3: SECCIÓN 03 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 03</span>
    <h1>Alcance Técnico y Arquitectura del Ecosistema</h1>
</div>

<p>
    La plataforma se construye como un ecosistema multi-tenant limpio, heredando una arquitectura propia ya probada en otros proyectos en producción. No requiere aplicaciones móviles nativas (Android/iOS), ya que <strong>WhatsApp actúa como la interfaz móvil universal del agremiado</strong> y los administradores operan desde una aplicación web responsive.
</p>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 24%;">Componente</th>
            <th style="width: 26%;">Tecnología</th>
            <th style="width: 50%;">Responsabilidad en la Plataforma</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1. Core API Multi-Tenant</strong></td>
            <td>Laravel 13 (PHP 8.3) + Octane (FrankenPHP) + PostgreSQL 16 + Redis</td>
            <td>Gestiona suscriptores (<code>tenant_id</code>), ingesta de deuda (Excel/API), cálculo determinístico (<code>bcmath</code> / <code>numeric(18,2)</code>), tasa BCV, campañas WhatsApp, conciliación bancaria y emisión de recibos PDF.</td>
        </tr>
        <tr>
            <td><strong>2. Bóveda Bancaria</strong></td>
            <td>Módulo <code>BankCore</code> (Drivers Banplus 0174 y Banco Plaza 0138)</td>
            <td>Recibe webhooks push en tiempo real, ejecuta cobros C2P / Débito Inmediato, consulta estados de cuenta y garantiza idempotencia anti-duplicados sobre las cuentas del cliente.</td>
        </tr>
        <tr>
            <td><strong>3. IA Local Soberana</strong></td>
            <td>Ollama (<code>qwen2.5:3b</code> / <code>7b</code>) + Tesseract OCR</td>
            <td>Interpreta mensajes en lenguaje natural y extrae datos estructurados (referencia, monto, banco) de texto o captures. <strong>Nunca calcula saldos ni aprueba pagos</strong>; solo traduce la intención para que el Core ejecute.</td>
        </tr>
        <tr>
            <td><strong>4. Plataforma Web Backoffice</strong></td>
            <td>Vue 3 + Vite + TailwindCSS (SPA Responsive)</td>
            <td><strong>Consola SuperAdmin (Authenology):</strong> alta/baja de gremios, planes y monitoreo. <strong>Portal del Gremio:</strong> carga Excel/CSV, campañas, indicadores diarios, listados PDF/Excel y emisión/descarga de comprobantes y solvencias.</td>
        </tr>
        <tr>
            <td><strong>5. Canal WhatsApp</strong></td>
            <td>Meta WhatsApp Cloud API (Conexión directa)</td>
            <td>Envío masivo de plantillas aprobadas (<code>UTILITY</code>), recepción de respuestas con botones interactivos y entrega de recibos PDF sin intermediarios SaaS.</td>
        </tr>
    </tbody>
</table>

<div class="callout-navy">
    <div class="callout-title">Principios de Ingeniería No Negociables</div>
    <ul style="margin: 2px 0 0 0;">
        <li><strong>Aislamiento por <code>tenant_id</code>:</strong> Cada gremio opera con sus propias credenciales bancarias, token de Meta y cartera aislada.</li>
        <li><strong>Determinismo financiero:</strong> Toda conciliación corre dentro de transacciones con bloqueo (<code>lockForUpdate</code>) e idempotencia estricta.</li>
        <li><strong>Cero desarrollo móvil nativo:</strong> Todo el flujo del agremiado ocurre dentro de WhatsApp, reduciendo costos y tiempo de salida a producción.</li>
    </ul>
</div>

<!-- ==================== PÁGINA 4: SECCIÓN 04 (NUEVA) ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 04</span>
    <h1>Tecnologías del Bot WhatsApp + IA y Perfil Técnico Requerido</h1>
</div>

<h2>Stack tecnológico para la construcción del Bot WhatsApp + IA</h2>
<table class="data-table compact">
    <thead>
        <tr>
            <th style="width: 24%;">Capa del Bot</th>
            <th style="width: 28%;">Tecnología / Protocolo</th>
            <th style="width: 48%;">Función en la Construcción y Operación</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Canal y Mensajería</strong></td>
            <td>Meta WhatsApp Cloud API (Graph API v21+)</td>
            <td>Envío de plantillas <code>UTILITY</code> aprobadas, mensajes interactivos (botones/listas) y entrega de documentos PDF sin intermediarios.</td>
        </tr>
        <tr>
            <td><strong>Recepción y Seguridad</strong></td>
            <td>Webhooks HTTPS en Laravel 13 (Octane / FrankenPHP)</td>
            <td>Validación criptográfica <code>X-Hub-Signature-256</code> y respuesta asíncrona (&lt; 200ms) para evitar reintentos duplicados de Meta.</td>
        </tr>
        <tr>
            <td><strong>Orquestación y Colas</strong></td>
            <td>Redis + Laravel Horizon / Supervisor</td>
            <td>Despacho masivo con <em>rate-limiting</em> controlado y reintentos automáticos sin bloquear los webhooks entrantes.</td>
        </tr>
        <tr>
            <td><strong>Motor Conversacional</strong></td>
            <td>Máquina de estados en PHP/Laravel + Redis</td>
            <td>Control determinístico de flujos guiados (consulta de saldo, reporte de pago, OTP C2P) con sesiones de TTL 24–72 horas.</td>
        </tr>
        <tr>
            <td><strong>IA Local y OCR</strong></td>
            <td>Ollama (<code>qwen2.5:3b</code> / <code>7b</code>) + Tesseract OCR</td>
            <td>Clasifica intención y extrae JSON (referencia, monto, banco) de texto libre o captures. <strong>Nunca aprueba pagos</strong>; el Core valida en Bóveda.</td>
        </tr>
        <tr>
            <td><strong>Comprobantes</strong></td>
            <td>DomPDF + Puente Firma Electrónica</td>
            <td>Generación al vuelo de Recibos de Pago PDF y conexión opcional al módulo de Solvencias firmadas por Authenology C.A.</td>
        </tr>
    </tbody>
</table>

<h2>Perfil técnico requerido para configuración y construcción</h2>
<p style="font-size: 8.5pt; color: #475569;">
    Al reutilizar componentes de integración bancaria, IA y backoffice ya probados en otros proyectos en producción, <strong>no se requiere equipo de desarrollo móvil ni científicos de datos</strong>. El proyecto se ejecuta con 3 perfiles concretos:
</p>
<table class="data-table compact">
    <thead>
        <tr>
            <th style="width: 26%;">Perfil Técnico</th>
            <th style="width: 26%;">Competencias Clave</th>
            <th style="width: 48%;">Responsabilidad Directa en el Proyecto</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1. Arquitecto / Backend Senior</strong><br><span class="badge">PHP 8.3 / Laravel 13</span></td>
            <td>Meta Cloud API, Webhooks, Redis/Horizon, PostgreSQL, Ollama/OCR, <code>bcmath</code></td>
            <td>Construir la máquina de estados del bot, integrar Meta Cloud API, adaptar <code>BankCore</code> multi-tenant y blindar la conciliación bancaria.</td>
        </tr>
        <tr>
            <td><strong>2. Desarrollador Frontend</strong><br><span class="badge badge-navy">Vue 3 / Vite / Tailwind</span></td>
            <td>SPA responsive, consumo de APIs REST (Sanctum), manejo de Excel/CSV</td>
            <td>Adaptar nuestra base web administrativa probada en producción para desplegar la Consola SuperAdmin de Authenology y el Portal de cada Gremio.</td>
        </tr>
        <tr>
            <td><strong>3. DevOps / Infraestructura</strong><br><span class="badge badge-navy">Equipo Authenology C.A.</span></td>
            <td>Linux, FrankenPHP/Nginx, PostgreSQL 16, Redis, TLS 1.3, Meta Business</td>
            <td>Aprovisionar servidores, configurar firewall/whitelists bancarias, desplegar Ollama y acompañar el alta en Meta Business Manager.</td>
        </tr>
    </tbody>
</table>

<div class="callout" style="padding: 6px 10px; margin: 6px 0 0 0; font-size: 8.2pt; line-height: 1.35;">
    <div class="callout-title" style="font-size: 8.5pt; margin-bottom: 2px;">Habilitador de Velocidad: Cuotas de Inteligencia Artificial Corporativas</div>
    Para garantizar la entrega del MVP en los tiempos estimados (<strong>4 a 6 semanas</strong>) con un equipo técnico compacto y altos estándares de calidad, se requiere disponer de acceso a <strong>cuotas de Inteligencia Artificial corporativas</strong> para ingeniería de software, pruebas automatizadas y documentación durante la fase de construcción.
</div>

<!-- ==================== PÁGINA 5: SECCIÓN 05 (OLLAMA) ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 05</span>
    <h1>Inteligencia Artificial Local (Ollama): Finalidad y Utilidad</h1>
</div>

<p>
    <strong>Ollama</strong> es el motor que permite ejecutar modelos de lenguaje (<code>qwen2.5:3b</code> / <code>7b</code>) <strong>de forma 100% local en los servidores de Authenology C.A.</strong>, sin depender de APIs externas ni pagar por tokens. Su finalidad es resolver la interacción real de los agremiados que escriben en lenguaje natural o envían capturas de pantalla sin seguir menús rígidos.
</p>

<h2>¿Para qué sirve Ollama dentro del proyecto?</h2>
<table class="data-table compact">
    <thead>
        <tr>
            <th style="width: 28%;">Función en el Bot</th>
            <th style="width: 72%;">Utilidad Práctica en la Operación Gremial</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>1. Clasificación de intención (Lenguaje libre)</strong></td>
            <td>Interpreta mensajes naturales (<em>"buenas, cuánto debo de este trimestre"</em>, <em>"ya transferí, necesito mi solvencia"</em>) y los traduce a acciones concretas (<code>CONSULTAR_SALDO</code>, <code>REPORTAR_PAGO</code>, <code>SOLICITAR_SOLVENCIA</code>), evitando frustración por menús rígidos.</td>
        </tr>
        <tr>
            <td><strong>2. Extracción estructurada (Texto y OCR a JSON)</strong></td>
            <td>Limpia reportes desordenados o texto extraído de captures por <strong>Tesseract OCR</strong>, devolviendo un JSON estructurado (<code>banco_origen</code>, <code>referencia</code>, <code>monto</code>) listo para que el Core lo verifique.</td>
        </tr>
        <tr>
            <td><strong>3. Reducción de carga administrativa</strong></td>
            <td>Filtra y resuelve automáticamente consultas repetitivas (cómo pagar, tasa BCV del día, reenvío de comprobantes) para que el personal del gremio solo atienda excepciones reales.</td>
        </tr>
    </tbody>
</table>

<div class="callout-navy" style="padding: 7px 10px; margin: 6px 0 8px 0; font-size: 8.2pt; line-height: 1.38;">
    <div class="callout-title" style="font-size: 8.6pt; margin-bottom: 3px;">Ejemplo real de procesamiento en segundos</div>
    <strong>Entrada del agremiado:</strong> <em>"Pagué 2.450 Bs por pago móvil desde Banesco ref 483920 hoy"</em><br>
    <strong>Salida estructurada de Ollama:</strong> <code>{"intencion":"REPORTAR_PAGO", "banco":"0134", "referencia":"483920", "monto":"2450.00"}</code> &rarr; el Core consulta la Bóveda y concilia.
</div>

<div class="callout" style="padding: 7px 10px; margin: 6px 0 8px 0; font-size: 8.3pt; line-height: 1.38;">
    <div class="callout-title" style="font-size: 8.7pt; margin-bottom: 2px;">Regla de Seguridad Financiera: "Ollama interpreta, Laravel decide"</div>
    Ollama <strong>nunca</strong> calcula saldos, <strong>nunca</strong> aplica tasas BCV ni aprueba pagos. Solo traduce texto/OCR a datos estructurados; el <strong>Core API en Laravel</strong> valida de forma determinística contra la Bóveda Bancaria (<code>bcmath</code> + <code>lockForUpdate</code>) y solo liquida si el dinero entró realmente a la cuenta del gremio.
</div>

<h2>Ventajas de operar con Ollama local vs. APIs comerciales externas</h2>
<ul style="font-size: 8.5pt; line-height: 1.38; margin-bottom: 4px;">
    <li><strong>Costo $0 por mensaje/token:</strong> Escalar a 15 o 30 gremios con miles de conversaciones mensuales no genera facturas variables crecientes a terceros (OpenAI / Gemini).</li>
    <li><strong>Privacidad bancaria y soberanía de datos:</strong> Ninguna cédula, referencia bancaria ni capture de pago sale de los servidores de Authenology C.A.</li>
    <li><strong>Monetización de infraestructura propia:</strong> Aprovecha el cómputo ya disponible en Authenology (a diferencia de las <em>cuotas de IA corporativas</em>, destinadas únicamente a acelerar la ingeniería durante las 4–6 semanas de construcción).</li>
</ul>

<!-- ==================== PÁGINA 6: SECCIÓN 06 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 06</span>
    <h1>Facilidad de Uso para Suscriptores y Agremiados</h1>
</div>

<h2>Para el Gremio Suscriptor: Dos vías de integración sin fricción</h2>
<ul>
    <li><strong>Modo Carga de Archivos (Excel / CSV):</strong> Ideal para gremios sin departamento de sistemas. Suben su listado de morosos desde el portal web, el sistema valida teléfonos y montos en segundos, y lanzan la campaña de cobranza el mismo día.</li>
    <li><strong>Modo Conexión Directa (API REST / Webhooks):</strong> Para gremios con software administrativo propio. Se conectan vía tokens Sanctum para consultar saldos en tiempo real y recibir notificaciones automáticas cada vez que un pago es conciliado en la Bóveda.</li>
</ul>

<h2>Para el Agremiado: Experiencia guiada en 4 pasos por WhatsApp</h2>
<div class="step-row">
    <span class="step-num">Paso 1 — Aviso Inteligente:</span> El agremiado recibe un mensaje oficial con su nombre, saldo en USD y equivalente en Bs (tasa BCV del día), acompañado de botones rápidos: <em>[Consultar detalle]</em> · <em>[Datos de pago]</em> · <em>[Pagar / Reportar]</em>.
</div>
<div class="step-row">
    <span class="step-num">Paso 2 — Pago o Reporte:</span> Puede pagar por Pago Móvil / Transferencia y enviar la referencia o capture, o bien autorizar un cobro <strong>C2P directo</strong> (en bancos soportados como Banco Plaza) ingresando su clave dinámica OTP.
</div>
<div class="step-row">
    <span class="step-num">Paso 3 — Validación en Bóveda:</span> Si escribió en texto libre, Ollama estructura los datos; luego el Core consulta la Bóveda Bancaria y confirma el abono real en segundos (sin intervención humana).
</div>
<div class="step-row">
    <span class="step-num">Paso 4 — Cierre Automático:</span> El sistema liquida la deuda, actualiza el saldo y entrega el <strong>Recibo de Pago en PDF</strong> por el mismo chat (y, si el gremio tiene el módulo activo, la <strong>Solvencia firmada por Authenology C.A.</strong>).
</div>

<h2>Ventajas del Backoffice Web y Emisión Documental</h2>
<ul>
    <li><strong>Listados y reportes exportables (PDF / Excel):</strong> Exportación directa de transacciones conciliadas, movimientos de Bóveda y cartera pendiente.</li>
    <li><strong>Indicadores de gestión y alcance por día:</strong> Tablero con métricas diarias de mensajes entregados, pagos conciliados, monto recaudado y efectividad de cada campaña.</li>
    <li><strong>Emisión y entrega dual de documentos (Comprobante de Pago / Solvencia):</strong> Generación y entrega del documento correspondiente según el caso (Comprobante de Pago o Constancia de Solvencia), disponible tanto de forma automática para el agremiado vía <strong>WhatsApp</strong> como para consulta, descarga o reenvío desde la <strong>gestión web del Backoffice</strong>.</li>
</ul>

<!-- ==================== PÁGINA 7: SECCIÓN 07 (FLUJO OPERATIVO) ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 07</span>
    <h1>Flujo Operativo: Backoffice, WhatsApp Oficial y Conciliación</h1>
</div>

<p style="font-size: 8.5pt; margin-bottom: 7px;">
    La implementación no depende de teléfonos encendidos ni de formularios complejos dentro de WhatsApp. Conecta el <strong>Backoffice Web</strong>, el <strong>Core API</strong>, la <strong>API Oficial de Meta</strong> y la <strong>Bóveda Bancaria</strong> en un ciclo automático de 5 etapas:
</p>

<div class="flow-box">
    <div class="flow-step-title">Etapa 1 — Backoffice Web (Carga de Data y Lanzamiento)</div>
    El administrador del gremio monta la cartera de morosos subiendo un archivo <strong>Excel / CSV</strong> (o sincronizando por API REST), revisa la validación automática de teléfonos y montos, y lanza la campaña de cobranza.
</div>
<div class="flow-arrow">&darr;</div>

<div class="flow-box flow-box-teal">
    <div class="flow-step-title">Etapa 2 — Core API + Colas Redis &rarr; Meta WhatsApp Cloud API</div>
    El sistema despacha plantillas <code>UTILITY</code> aprobadas de forma controlada (sin riesgo de bloqueo) con botones interactivos nativos: <em>[Ver detalle]</em> &middot; <em>[Datos de pago]</em> &middot; <em>[Reportar pago]</em>. <em>No requiere construir formularios en Fase 1.</em>
</div>
<div class="flow-arrow">&darr;</div>

<div class="flow-box">
    <div class="flow-step-title">Etapa 3 — Interacción del Agremiado &rarr; Webhook HTTPS</div>
    El agremiado pulsa un botón, escribe en lenguaje libre, envía un capture de pago o autoriza un cobro C2P. Meta notifica al servidor en milisegundos vía Webhook verificado (<code>X-Hub-Signature-256</code>).
</div>
<div class="flow-arrow">&darr;</div>

<div class="flow-box flow-box-teal">
    <div class="flow-step-title">Etapa 4 — Ollama (IA Local) + Bóveda Bancaria (Validación Real)</div>
    Si el mensaje es texto libre o capture, Ollama + OCR extraen el JSON (referencia, monto, banco). El Core API consulta de forma determinística la <strong>Bóveda Bancaria</strong> (Banplus / Banco Plaza) y verifica el ingreso real de fondos.
</div>
<div class="flow-arrow">&darr;</div>

<table class="two-col" style="margin: 0 0 8px 0;">
    <tr>
        <td class="col-card" style="border-left: 4px solid #0D9488; background-color: #F0FDFA; border-color: #99F6E4;">
            <div class="card-title" style="font-size: 8.5pt;">Etapa 5A — Entrega al Agremiado (WhatsApp)</div>
            Liquidación automática de la deuda y envío inmediato del <strong>Comprobante de Pago</strong> o <strong>Solvencia PDF</strong> por el mismo chat.
        </td>
        <td class="col-spacer"></td>
        <td class="col-card" style="border-left: 4px solid #0F2744;">
            <div class="card-title" style="font-size: 8.5pt;">Etapa 5B — Descarga y Control (Backoffice Web)</div>
            El gremio consulta <strong>indicadores diarios de gestión y alcance</strong>, descarga listados en <strong>PDF o Excel</strong> y reenvía/emite documentos cuando corresponda.
        </td>
    </tr>
</table>

<div class="callout-navy" style="padding: 6px 10px; margin: 4px 0 0 0; font-size: 8.1pt; line-height: 1.34;">
    <div class="callout-title" style="font-size: 8.5pt; margin-bottom: 2px;">Requisitos de Puesta en Marcha en Meta (Sin Complejidad Operativa)</div>
    <strong>1.</strong> Cuenta <strong>Meta Business Manager</strong> verificada &middot; <strong>2.</strong> <strong>Número telefónico dedicado</strong> limpio (sin app personal activa) &middot; <strong>3.</strong> <strong>Tarjeta internacional</strong> en Meta para el consumo directo (~$0.0113/aviso) &middot; <strong>4.</strong> Aprobación de <strong>2 a 3 plantillas <code>UTILITY</code></strong> en el panel de Meta.
</div>

<!-- ==================== PÁGINA 8: SECCIÓN 08 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 08</span>
    <h1>Alcance de WhatsApp en Venezuela y Economía del Canal</h1>
</div>

<p>
    En Venezuela, WhatsApp es el canal de comunicación digital dominante: supera el <strong>90% de penetración en teléfonos inteligentes</strong> y concentra la atención diaria tanto de profesionales como de comercios. Frente al correo electrónico (&lt;20% de apertura), las notificaciones por WhatsApp alcanzan tasas de lectura superiores al <strong>85% en los primeros minutos</strong>, acelerando drásticamente el ciclo de cobro.
</p>

<div class="callout-navy">
    <div class="callout-title">Por qué Meta WhatsApp Cloud API Oficial (y no herramientas no oficiales como Evolution API)</div>
    Las herramientas no oficiales emulan WhatsApp Web y conllevan un <strong>alto riesgo de bloqueo permanente del número institucional</strong> al realizar cobranzas masivas. Con <strong>Meta Cloud API Oficial directa</strong> no hay riesgo de baneo, se habilitan botones interactivos nativos, se proyecta imagen institucional verificada y no se pagan licencias a intermediarios.
</div>

<h2>Tarifas oficiales de Meta para Venezuela (Resto de Latinoamérica)</h2>
<table class="data-table">
    <thead>
        <tr>
            <th>Categoría de Mensaje</th>
            <th>Tarifa Meta (USD)</th>
            <th>Aplicación en la Plataforma</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Mensajes entrantes del agremiado</strong></td>
            <td><strong>$0.00 (100% gratis)</strong></td>
            <td>Consultas, reportes de pago, envío de captures o selección de botones.</td>
        </tr>
        <tr>
            <td><strong>Mensajes de servicio (ventana 24h)</strong></td>
            <td><strong>1,000 gratis/mes</strong> (luego $0.0113)</td>
            <td>Respuestas automáticas del asistente IA dentro de la conversación abierta.</td>
        </tr>
        <tr>
            <td><strong>Plantilla de Utilidad (<code>UTILITY</code>)</strong></td>
            <td><strong>$0.0113 por entregado</strong></td>
            <td>Avisos masivos de cobranza, estados de cuenta y envío de recibos.</td>
        </tr>
        <tr>
            <td><strong>Plantilla de Marketing</strong></td>
            <td><strong>$0.0740 por entregado</strong></td>
            <td>Uso opcional para eventos, cursos o promociones del gremio.</td>
        </tr>
    </tbody>
</table>

<p style="font-size: 8.5pt; color: #475569;">
    <strong>Referencia práctica:</strong> Una campaña mensual de cobranza a <strong>3,000 agremiados</strong> con respuestas automáticas tiene un costo directo de Meta de aproximadamente <strong>$45 USD/mes</strong>. Con recuperar apenas 3 a 5 cuotas morosas adicionales, el canal se financia por completo.
</p>

<!-- ==================== PÁGINA 9: SECCIÓN 09 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 09</span>
    <h1>Bóveda Bancaria Garantizada ("Authenology NO Toca el Dinero")</h1>
</div>

<div class="callout">
    <div class="callout-title">Garantía de Tesorería y Cumplimiento Regulatorio</div>
    La Bóveda Bancaria se configura directamente sobre las <strong>cuentas recaudadoras titularidad de cada gremio suscriptor</strong>. Los pagos fluyen <strong>100% directo entre el agremiado y la cuenta bancaria del cliente</strong>. Authenology C.A. nunca intermedia, custodia ni retiene fondos de terceros, eliminando cualquier riesgo o exposición regulatoria de intermediación financiera.
</div>

<h2>Productos bancarios soportados (Banplus y Banco Plaza)</h2>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 22%;">Entidad Bancaria</th>
            <th style="width: 48%;">Servicios y Productos Integrados</th>
            <th style="width: 30%;">Ventana Histórica y Seguridad</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Banplus Banco Universal</strong><br><span class="badge badge-navy">Código 0174</span></td>
            <td>
                • <strong>Pago Móvil P2C / P2P:</strong> Validación y notificaciones push (Webhook) en tiempo real.<br>
                • <strong>Transferencias:</strong> Verificación y notificación push (<code>TRF</code>).<br>
                • <strong>Estado de Cuenta:</strong> Consulta automatizada de movimientos.<br>
                • <strong>Cobro C2P:</strong> Soportado por Banplus (requiere solicitar la activación del servicio al momento de la contratación bancaria).
            </td>
            <td>
                • Consulta histórica de <strong>hasta 60 días</strong>.<br>
                • Whitelist estricta de IPs oficiales Banplus y manejo de TLS/CA dedicado.
            </td>
        </tr>
        <tr>
            <td><strong>Banco Plaza</strong><br><span class="badge badge-navy">Código 0138</span></td>
            <td>
                • <strong>Cobro en Línea C2P:</strong> Débito directo con clave dinámica OTP/SMS, catálogo de bancos y reversos.<br>
                • <strong>Débito Inmediato (Debin / CCE):</strong> Cobro interbancario.<br>
                • <strong>Pago Móvil P2P / P2C y Transferencias:</strong> Comprobación + Webhooks Push en tiempo real.<br>
                • <strong>Saldos y Movimientos:</strong> Consulta directa + emisión opcional P2P/CCE.
            </td>
            <td>
                • Consulta operativa recomendada de <strong>60 días</strong>.<br>
                • OAuth2 + Firma <code>HMAC-SHA256</code> + <code>api-key</code> + idempotencia por <code>id_ope_se</code>.
            </td>
        </tr>
    </tbody>
</table>

<!-- ==================== PÁGINA 10: SECCIÓN 10 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 10</span>
    <h1>Seguridad, Aislamiento y Política de Retención de 60 Días</h1>
</div>

<h2>Controles de seguridad de grado bancario</h2>
<ul>
    <li><strong>Aislamiento Multi-Tenant estricto:</strong> Cada gremio opera bajo su propio <code>tenant_id</code> lógico, con credenciales bancarias y tokens de Meta cifrados en reposo (<code>AES-256</code>) y tráfico exclusivamente bajo <strong>TLS 1.3</strong>.</li>
    <li><strong>Protección de Webhooks (Fail-Closed):</strong> Los endpoints de Banplus, Banco Plaza y Meta validan lista blanca de IPs oficiales y firmas criptográficas (<code>HMAC-SHA256</code> / <code>X-Hub-Signature-256</code>) antes de procesar cualquier dato.</li>
    <li><strong>Idempotencia y precisión financiera:</strong> Una misma referencia bancaria nunca puede conciliarse dos veces (bloqueo transaccional). Todos los cálculos monetarios usan aritmética exacta (<code>bcmath</code> / <code>numeric(18,2)</code>).</li>
</ul>

<h2>Política de Retención de Datos (Alineada a la ventana bancaria de 60 días)</h2>
<p>
    En coherencia con la ventana de consulta de <strong>60 días de antigüedad</strong> sugerida por Banplus y Banco Plaza, la plataforma aplica una política de minimización de datos que protege la privacidad del gremio y mantiene el almacenamiento liviano:
</p>

<table class="data-table">
    <thead>
        <tr>
            <th style="width: 30%;">Tipo de Registro</th>
            <th style="width: 26%;">Retención Activa</th>
            <th style="width: 44%;">Política de Ciclo de Vida</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Movimientos Bóveda Bancaria</strong></td>
            <td><strong>60 días en línea</strong> (ventana bancaria)</td>
            <td>Sincronización activa de 60 días; logs de conciliación exportables (Excel/PDF) y respaldo histórico hasta 12–24 meses según plan.</td>
        </tr>
        <tr>
            <td><strong>Archivos Excel / CSV de Deuda</strong></td>
            <td><strong>60 días</strong></td>
            <td>Activos durante la campaña de cobranza; purga automática del archivo original tras 60 días.</td>
        </tr>
        <tr>
            <td><strong>Captures / Imágenes WhatsApp</strong></td>
            <td><strong>60 días</strong></td>
            <td>Una vez conciliado el pago contra el banco real, la imagen se purga automáticamente a los 60 días para optimizar disco.</td>
        </tr>
        <tr>
            <td><strong>Sesión Conversacional IA</strong></td>
            <td><strong>24 a 72 horas</strong></td>
            <td>Contexto temporal de chat con expiración automática (TTL); trazabilidad de estados Meta conservada 6–12 meses.</td>
        </tr>
    </tbody>
</table>

<!-- ==================== PÁGINA 11: SECCIÓN 11 ==================== -->
<div class="page-break"></div>
<div class="section-header">
    <span class="section-num">Sección 11</span>
    <h1>Modelo Comercial, Fee por Cobranza y Agenda de Reunión</h1>
</div>

<h2>Esquema comercial sugerido (SaaS + Cuota de Participación)</h2>
<table class="data-table">
    <thead>
        <tr>
            <th style="width: 28%;">Concepto</th>
            <th style="width: 32%;">Estructura Sugerida</th>
            <th style="width: 40%;">Beneficio para el Cliente y Authenology</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Fee por Cobranza Efectiva</strong><br><span class="badge">Cuota de Participación</span></td>
            <td><strong>1.5% a 2.5%</strong> sobre cada cobranza efectivamente conciliada en Bóveda (mínimo sugerido <strong>$0.35 USD</strong> en cuotas bajas).</td>
            <td>Modelo de éxito compartido: <strong>el gremio solo paga fee cuando efectivamente cobra</strong> y Authenology escala ingresos con el volumen recaudado.</td>
        </tr>
        <tr>
            <td><strong>Suscripción Base Mensual</strong></td>
            <td>Renta fija escalonada según plan (<em>Esencial Excel</em> / <em>Profesional API + Bóveda</em> / <em>Federación</em>).</td>
            <td>Cubre alojamiento en servidores Authenology, mantenimiento de Bóveda Bancaria, IA local y soporte técnico.</td>
        </tr>
        <tr>
            <td><strong>Consumo WhatsApp Meta</strong></td>
            <td>Tarifa oficial directa (~$0.0113 USD/aviso) sin sobreprecio oculto.</td>
            <td>Transparencia total; el gremio asume su consumo real según tamaño de cartera.</td>
        </tr>
        <tr>
            <td><strong>Módulo Firma Electrónica</strong><br><span class="badge badge-navy">Opcional</span></td>
            <td>Tarifa por constancia de solvencia firmada electrónicamente.</td>
            <td>Ingreso adicional de alto margen para el negocio core de Authenology C.A.</td>
        </tr>
    </tbody>
</table>

<h2>Proyección ilustrativa de ingresos para Authenology C.A.</h2>
<p style="font-size: 8.2pt; color: #475569; margin-bottom: 5px;">
    Supuesto conservador: gremio promedio con 1,500 pagos conciliados/mes de $20 USD promedio ($30,000 USD recaudados/mes), fee del 2.0% ($600 USD/mes) + suscripción base ($150 USD/mes) = <strong>$750 USD/mes por gremio</strong> (sin incluir add-on de firma electrónica).
</p>
<table class="data-table">
    <thead>
        <tr>
            <th>Escenario de Adopción</th>
            <th>Gremios Activos</th>
            <th>Recaudación Procesada / Mes</th>
            <th>Ingreso Bruto Estimado Authenology / Mes</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td><strong>Fase Piloto / Arranque</strong></td>
            <td>5 gremios</td>
            <td>$150,000 USD</td>
            <td><strong>~$3,750 USD / mes</strong></td>
        </tr>
        <tr>
            <td><strong>Expansión Nacional</strong></td>
            <td>15 gremios</td>
            <td>$450,000 USD</td>
            <td><strong>~$11,250 USD / mes</strong></td>
        </tr>
        <tr>
            <td><strong>Consolidación</strong></td>
            <td>30 gremios</td>
            <td>$900,000 USD</td>
            <td><strong>~$22,500 USD / mes</strong></td>
        </tr>
    </tbody>
</table>

<div class="callout-navy" style="margin-top: 8px; padding: 8px 11px;">
    <div class="callout-title">Agenda Sugerida para la Reunión de Mañana (08 de diciembre de 2026)</div>
    <ol style="margin: 3px 0 0 0; padding-left: 17px; font-size: 8.4pt;">
        <li>Definir el esquema societario / alianza comercial entre desarrollo e infraestructura Authenology C.A.</li>
        <li>Acordar el porcentaje definitivo del <strong>fee por cobranza efectiva</strong> (rango 1.5% – 2.5%) y planes base.</li>
        <li>Validar capacidad disponible en servidores de Authenology para desplegar Core API, Redis, PostgreSQL y Ollama.</li>
        <li>Seleccionar el <strong>primer gremio piloto</strong> y gestionar su cuenta Meta WhatsApp Cloud API + credenciales bancarias.</li>
        <li>Aprobar cronograma de lanzamiento MVP en <strong>4 a 6 semanas</strong>, habilitando el acceso a <strong>cuotas de IA corporativas</strong> para acelerar el desarrollo y reutilizando la base de Bóveda Bancaria ya operativa.</li>
    </ol>
</div>

</body>
</html>
HTML;

$dompdf->loadHtml($html, 'UTF-8');
$dompdf->render();

// Encabezado y pie de página dinámicos para tamaño Carta (excepto portada)
$canvas = $dompdf->getCanvas();
$canvas->page_script(function ($pageNumber, $pageCount, $canvas, $fontMetrics) {
    if ($pageNumber <= 1) {
        return;
    }
    $w = $canvas->get_width();
    $h = $canvas->get_height();
    $font = $fontMetrics->getFont('DejaVu Sans', 'normal');
    $mutedColor = [0.45, 0.51, 0.59];
    $lineColor = [0.80, 0.84, 0.88];

    // Encabezado sutil
    $headerText = 'Authenology C.A. · Propuesta Estratégica de Cobranza Inteligente';
    $canvas->text(42, 22, $headerText, $font, 7, $mutedColor);
    $canvas->line(42, 32, $w - 42, 32, $lineColor, 0.5);

    // Pie de página
    $canvas->line(42, $h - 40, $w - 42, $h - 40, $lineColor, 0.5);
    $leftFooterLine1 = 'Propuesta Estratégica Authenology C.A. — Documento Confidencial';
    $leftFooterLine2 = 'Darwin Padrino · Email: drinowar@gmail.com · Tel.: +58 4126165227';
    $rightFooter = "Página {$pageNumber} de {$pageCount}";
    $rightWidth = $fontMetrics->getTextWidth($rightFooter, $font, 7.2);

    $canvas->text(42, $h - 33, $leftFooterLine1, $font, 7.2, $mutedColor);
    $canvas->text(42, $h - 23, $leftFooterLine2, $font, 6.8, $mutedColor);
    $canvas->text($w - 42 - $rightWidth, $h - 28, $rightFooter, $font, 7.2, $mutedColor);
});

$outputPath = __DIR__ . '/Propuesta_Cobranza_Inteligente_Authenology.pdf';
file_put_contents($outputPath, $dompdf->output());

echo "PDF generado exitosamente en: {$outputPath}\n";
echo 'Tamaño: ' . filesize($outputPath) . " bytes\n";
