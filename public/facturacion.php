
<?php
require_once dirname(__DIR__) . '/views/sesion.php';
exigirAdministrador();
$paginaActual = basename($_SERVER['PHP_SELF']);
$hoy = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <title>MediCitas | Facturación</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261207-electric">

    <style>
        .billing-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 25px;
        }

        .billing-stat {
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 13px;
            padding: 20px;
        }

        .billing-stat .stat-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 20px;
            margin-bottom: 13px;
        }

        .billing-stat small {
            color: #8290a3;
            display: block;
        }

        .billing-stat h4 {
            margin: 5px 0 0;
            color: #233b53;
            font-size: 23px;
            font-weight: 750;
        }

        .stat-blue .stat-icon {
            background: #e8f3ff;
            color: #2477ba;
        }

        .stat-green .stat-icon {
            background: #e6f7ef;
            color: #21965d;
        }

        .stat-orange .stat-icon {
            background: #fff3df;
            color: #c58a1d;
        }

        .stat-red .stat-icon {
            background: #ffeded;
            color: #d14b4b;
        }

        .billing-card {
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 13px;
            padding: 22px;
            margin-bottom: 22px;
        }

        .billing-card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .billing-card-header h5 {
            margin: 0;
            color: #263d55;
            font-weight: 700;
        }

        .billing-card-header p {
            color: #8290a3;
            font-size: 13px;
            margin: 5px 0 0;
        }

        .money {
            font-weight: 700;
            color: #263d55;
            white-space: nowrap;
        }

        .billing-status {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 650;
        }

        .status-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .status-pagada {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-anulada {
            background: #f8d7da;
            color: #842029;
        }

        .invoice-preview {
            border: 1px solid #e5eaf0;
            border-radius: 12px;
            padding: 25px;
            background: #fff;
        }

        .invoice-brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .invoice-brand-icon {
            width: 45px;
            height: 45px;
            border-radius: 12px;
            background: #e8f3ff;
            color: #17669c;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 23px;
        }

        .invoice-brand h5 {
            margin: 0;
            font-weight: 800;
            color: #17456f;
        }

        .invoice-brand small {
            color: #8290a3;
        }

        .invoice-total {
            background: #f1f7fc;
            border-radius: 10px;
            padding: 16px;
            margin-top: 16px;
        }

        .invoice-total strong {
            font-size: 25px;
            color: #12689a;
        }

        .empty-billing {
            text-align: center;
            padding: 35px 15px;
            color: #8492a5;
        }

        .empty-billing i {
            font-size: 35px;
        }

        .billing-actions {
            display: flex;
            gap: 6px;
            white-space: nowrap;
        }

        @media(max-width: 1050px) {
            .billing-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media(max-width: 600px) {
            .billing-grid {
                grid-template-columns: 1fr;
            }

            .billing-card {
                padding: 15px;
            }
        }

        @media print {
            body * {
                visibility: hidden !important;
            }

            #areaImpresion,
            #areaImpresion * {
                visibility: visible !important;
            }

            #areaImpresion {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                padding: 25px;
                border: none;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<div class="app-container">

    <!-- MENÚ LATERAL -->

    <aside class="sidebar">

        <a href="menu.php" class="brand" aria-label="Volver al dashboard">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div>
                <h4>MediCitas</h4>
                <small>Gestión médica</small>
            </div>
        </a>

        <div class="menu-label">MENÚ PRINCIPAL</div>

        <nav class="menu">

            <a href="menu.php"
               class="menu-link <?= $paginaActual === 'menu.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <a href="pacientes.php"
               class="menu-link <?= $paginaActual === 'pacientes.php' ? 'active' : '' ?>">
                <i class="bi bi-people"></i>
                <span>Pacientes</span>
            </a>

            <a href="medicos.php"
               class="menu-link <?= $paginaActual === 'medicos.php' ? 'active' : '' ?>">
                <i class="bi bi-person-badge"></i>
                <span>Médicos</span>
            </a>

            <a href="especialidades.php"
               class="menu-link <?= $paginaActual === 'especialidades.php' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-pulse"></i>
                <span>Especialidades</span>
            </a>

            <a href="consultas.php"
               class="menu-link <?= $paginaActual === 'consultas.php' ? 'active' : '' ?>">
                <i class="bi bi-clipboard2-heart"></i>
                <span>Consultas</span>
            </a>

            <a href="citas.php"
               class="menu-link <?= $paginaActual === 'citas.php' ? 'active' : '' ?>">
                <i class="bi bi-calendar2-check"></i>
                <span>Citas médicas</span>
            </a>

            <a href="facturacion.php"
               class="menu-link <?= $paginaActual === 'facturacion.php' ? 'active' : '' ?>">
                <i class="bi bi-receipt"></i>
                <span>Facturación</span>
            </a>

        </nav>

        <div class="sidebar-footer">
            <div class="user-avatar">JF</div>
            <div>
                <strong>Administrador</strong>
                <small>Panel de gestión</small>
            </div>
            <i class="bi bi-three-dots"></i>
        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Facturación y pagos</h5>
                <p>Administra las facturas, cobros y saldos de la clínica</p>
            </div>

            <div class="topbar-actions">
                <button class="icon-button" type="button" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                </button>

                <?php require dirname(__DIR__) . '/views/menu_usuario.php'; ?>
            </div>

        </header>

        <!-- INDICADORES -->

        <section class="billing-grid">

            <article class="billing-stat stat-blue">
                <div class="stat-icon">
                    <i class="bi bi-receipt"></i>
                </div>
                <small>Total facturado</small>
                <h4 id="totalFacturado">L. 0.00</h4>
            </article>

            <article class="billing-stat stat-green">
                <div class="stat-icon">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <small>Total recaudado</small>
                <h4 id="totalRecaudado">L. 0.00</h4>
            </article>

            <article class="billing-stat stat-orange">
                <div class="stat-icon">
                    <i class="bi bi-hourglass-split"></i>
                </div>
                <small>Saldo pendiente</small>
                <h4 id="saldoPendiente">L. 0.00</h4>
            </article>

            <article class="billing-stat stat-red">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text"></i>
                </div>
                <small>Facturas registradas</small>
                <h4 id="cantidadFacturas">0</h4>
            </article>

        </section>

        <!-- FORMULARIOS -->

        <section class="row g-3 mb-4">

            <div class="col-lg-6">

                <article class="billing-card h-100">

                    <div class="billing-card-header">
                        <div>
                            <h5>
                                <i class="bi bi-file-earmark-plus text-primary"></i>
                                Generar factura
                            </h5>
                            <p>Registra el cobro de un servicio médico</p>
                        </div>
                    </div>

                    <form id="formFactura">

                        <div class="mb-3">
                            <label for="facturaCita" class="form-label">
                                ID de la cita *
                            </label>
                            <select
                                id="facturaCita"
                                class="form-select"
                                required
                                disabled>
                                <option value="">Cargando citas...</option>
                            </select>
                            <small id="mensajeCitasFactura" class="form-text text-danger" role="alert"></small>
                        </div>

                        <div class="mb-3">
                            <label for="fechaFactura" class="form-label">
                                Fecha de factura *
                            </label>
                            <input
                                type="date"
                                id="fechaFactura"
                                class="form-control"
                                value="<?= htmlspecialchars($hoy) ?>"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="totalFactura" class="form-label">
                                Total a facturar (L.) *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">L.</span>
                                <input
                                    type="number"
                                    id="totalFactura"
                                    class="form-control"
                                    min="0.01"
                                    step="0.01"
                                    required
                                    placeholder="0.00">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="estadoFactura" class="form-label">
                                Estado inicial
                            </label>
                            <input
                                type="text"
                                id="estadoFactura"
                                class="form-control"
                                value="Pendiente"
                                readonly>
                            <small class="form-text text-muted">
                                La factura se marcará como pagada cuando los pagos registrados cubran el total.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-plus-circle"></i>
                            Generar factura
                        </button>

                    </form>

                </article>

            </div>

            <div class="col-lg-6">

                <article class="billing-card h-100">

                    <div class="billing-card-header">
                        <div>
                            <h5>
                                <i class="bi bi-wallet2 text-success"></i>
                                Registrar pago
                            </h5>
                            <p>Registra un abono o pago de factura</p>
                        </div>
                    </div>

                    <form id="formPago">

                        <div class="mb-3">
                            <label for="pagoFactura" class="form-label">
                                Número de factura *
                            </label>
                            <select id="pagoFactura" class="form-select" required>
                                <option value="">Selecciona una factura</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="montoPago" class="form-label">
                                Monto recibido (L.) *
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">L.</span>
                                <input
                                    type="number"
                                    id="montoPago"
                                    class="form-control"
                                    min="0.01"
                                    step="0.01"
                                    required
                                    placeholder="0.00">
                            </div>
                            <small id="saldoDisponible" class="text-secondary">
                                Selecciona una factura para consultar su saldo.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="metodoPago" class="form-label">
                                Método de pago *
                            </label>
                            <select id="metodoPago" class="form-select" required>
                                <option value="Efectivo">Efectivo</option>
                                <option value="Tarjeta">Tarjeta</option>
                                <option value="Transferencia">Transferencia</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="fechaPago" class="form-label">
                                Fecha de pago *
                            </label>
                            <input
                                type="date"
                                id="fechaPago"
                                class="form-control"
                                value="<?= htmlspecialchars($hoy) ?>"
                                required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle"></i>
                            Registrar pago
                        </button>

                    </form>

                </article>

            </div>

        </section>

        <!-- LISTADO DE FACTURAS -->

        <section class="billing-card">

            <div class="billing-card-header">

                <div>
                    <h5>Listado de facturas</h5>
                    <p>Consulta los cobros y el estado de cada factura</p>
                </div>

                <div class="d-flex gap-2 flex-wrap">

                    <select id="filtroEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Pendiente">Pendientes</option>
                        <option value="Pagada">Pagadas</option>
                        <option value="Anulada">Anuladas</option>
                    </select>

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        onclick="cargarFacturas()">
                        <i class="bi bi-arrow-clockwise"></i>
                        Actualizar
                    </button>

                </div>

            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>FACTURA</th>
                            <th>ID CITA</th>
                            <th>FECHA</th>
                            <th>TOTAL</th>
                            <th>PAGADO</th>
                            <th>SALDO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaFacturas">
                        <tr>
                            <td colspan="8">
                                <div class="empty-billing">
                                    <i class="bi bi-receipt"></i>
                                    <p class="mt-2 mb-0">
                                        Todavía no hay facturas registradas.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

            <p id="mensajeFacturas" class="text-danger mt-3" role="alert"></p>

            <div class="alert alert-info mt-3 mb-0">
                <i class="bi bi-info-circle"></i>
                Las facturas y los pagos se guardan en la base de datos.
            </div>

        </section>

        <footer class="footer">
            MediCitas © 2026 · Sistema de gestión de citas médicas
        </footer>

    </main>

</div>

<!-- MODAL DETALLE E IMPRESIÓN -->

<div class="modal fade" id="modalDetalle" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header no-print">
                <h5 class="modal-title">Comprobante de facturación</h5>
                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>

            <div class="modal-body">

                <div class="invoice-preview" id="areaImpresion">

                    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">

                        <div class="invoice-brand">
                            <div class="invoice-brand-icon">
                                <i class="bi bi-heart-pulse-fill"></i>
                            </div>
                            <div>
                                <h5>MediCitas</h5>
                                <small>Gestión médica</small>
                            </div>
                        </div>

                        <div class="text-end">
                            <h5 class="fw-bold mb-1">FACTURA</h5>
                            <strong id="detalleNumero">#0001</strong>
                            <div class="text-secondary small" id="detalleFecha"></div>
                        </div>

                    </div>

                    <hr>

                    <div class="row g-3">

                        <div class="col-6">
                            <small class="text-secondary">Referencia de cita</small>
                            <div class="fw-semibold" id="detalleCita"></div>
                        </div>

                        <div class="col-6 text-end">
                            <small class="text-secondary">Estado</small>
                            <div class="fw-semibold" id="detalleEstado"></div>
                        </div>

                    </div>

                    <hr>

                    <h6 class="fw-bold mb-3">Detalle del servicio</h6>

                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Descripción</th>
                                    <th class="text-end">Importe</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Servicio médico asociado a la cita</td>
                                    <td class="text-end money" id="detalleTotal"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="invoice-total">

                        <div class="d-flex justify-content-between mb-2">
                            <span>Total facturado</span>
                            <strong id="detalleGranTotal"></strong>
                        </div>

                        <div class="d-flex justify-content-between mb-2">
                            <span>Total pagado</span>
                            <span class="fw-bold" id="detallePagado"></span>
                        </div>

                        <div class="d-flex justify-content-between">
                            <span>Saldo pendiente</span>
                            <span class="fw-bold" id="detalleSaldo"></span>
                        </div>

                    </div>

                    <div class="text-center mt-4">
                        <small class="text-secondary">
                            Gracias por confiar en MediCitas.
                        </small>
                    </div>

                </div>

            </div>

            <div class="modal-footer no-print">

                <button type="button" class="btn btn-light"
                    data-bs-dismiss="modal">
                    Cerrar
                </button>

                <button type="button" class="btn btn-primary"
                    onclick="descargarFacturaPDF()">
                    <i class="bi bi-file-earmark-pdf"></i>
                    Descargar PDF
                </button>

            </div>

        </div>

    </div>

</div>

<div class="modal fade" id="modalConfirmarAnulacion" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Anular factura</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="mensajeConfirmarAnulacion">
                ¿Deseas anular esta factura?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarAnulacion">
                    Anular factura
                </button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div
        id="toastFactura"
        class="toast align-items-center text-bg-success border-0"
        role="status"
        aria-live="polite"
        aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="mensajeToastFactura"></div>
            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
                aria-label="Cerrar">
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ==========================================
// DATOS DE FACTURACIÓN
// ==========================================

let facturas = [];

let facturaActual = null;
let citasFacturables = [];
let facturaPendienteAnular = null;

const formFactura = document.getElementById("formFactura");
const formPago = document.getElementById("formPago");
const selectorCitaFactura = document.getElementById("facturaCita");
const campoEstadoFactura = document.getElementById("estadoFactura");
const modalConfirmarAnulacion = document.getElementById("modalConfirmarAnulacion");
const botonConfirmarAnulacion = document.getElementById("btnConfirmarAnulacion");

const tablaFacturas = document.getElementById("tablaFacturas");

const selectorFactura = document.getElementById("pagoFactura");

const filtroEstado = document.getElementById("filtroEstado");
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";

function mostrarToastFactura(mensaje, exito = true) {
    const toast = document.getElementById("toastFactura");
    document.getElementById("mensajeToastFactura").textContent = mensaje;
    toast.classList.remove("text-bg-success", "text-bg-danger");
    toast.classList.add(exito ? "text-bg-success" : "text-bg-danger");
    bootstrap.Toast.getOrCreateInstance(
        toast,
        {delay: 3500}
    ).show();
}

function descargarFacturaPDF() {
    const jsPDF = window.jspdf?.jsPDF;
    if (typeof jsPDF !== "function") {
        mostrarToastFactura("No se pudo cargar el generador de PDF. Verifica tu conexión.", false);
        return;
    }

    try {
        const texto = id => document.getElementById(id).textContent.trim();
        const numero = texto("detalleNumero").replace(/^#/, "");
        if (!/^\d+$/.test(numero)) {
            throw new Error("No se encontró una factura válida para generar el PDF.");
        }

        const documento = new jsPDF({orientation: "portrait", unit: "mm", format: "a4"});
        const izquierda = 20;
        const derecha = 190;
        const total = texto("detalleGranTotal");

        documento.setFont("helvetica", "bold");
        documento.setFontSize(20);
        documento.text("MediCitas", izquierda, 25);
        documento.setFontSize(15);
        documento.text("FACTURA", derecha, 25, {align: "right"});

        documento.setFont("helvetica", "normal");
        documento.setFontSize(10);
        documento.text("Gestión médica", izquierda, 32);
        documento.text("Comprobante #" + numero, derecha, 32, {align: "right"});
        documento.text("Fecha de factura: " + texto("detalleFecha"), izquierda, 45);
        documento.text("Referencia de cita: " + texto("detalleCita"), izquierda, 53);
        documento.text("Estado: " + texto("detalleEstado"), derecha, 53, {align: "right"});

        documento.setDrawColor(210, 218, 228);
        documento.line(izquierda, 60, derecha, 60);
        documento.setFont("helvetica", "bold");
        documento.setFontSize(12);
        documento.text("Detalle del servicio", izquierda, 70);

        documento.setFont("helvetica", "normal");
        documento.setFontSize(10);
        documento.text("Servicio médico asociado a la cita", izquierda, 80);
        documento.text(total, derecha, 80, {align: "right"});
        documento.line(izquierda, 86, derecha, 86);

        documento.setFont("helvetica", "bold");
        documento.text("Total facturado", izquierda, 97);
        documento.text(total, derecha, 97, {align: "right"});
        documento.setFont("helvetica", "normal");
        documento.text("Total pagado", izquierda, 106);
        documento.text(texto("detallePagado"), derecha, 106, {align: "right"});
        documento.text("Saldo pendiente", izquierda, 115);
        documento.text(texto("detalleSaldo"), derecha, 115, {align: "right"});

        documento.setDrawColor(210, 218, 228);
        documento.line(izquierda, 122, derecha, 122);
        documento.setFontSize(9);
        documento.text("Gracias por confiar en MediCitas.", 105, 132, {align: "center"});

        documento.save("factura-" + numero + ".pdf");
        mostrarToastFactura("PDF de la factura #" + numero + " generado correctamente.");
    } catch (error) {
        console.error("No se pudo generar el PDF de la factura.", error);
        mostrarToastFactura(error.message || "No se pudo generar el PDF de la factura.", false);
    }
}

async function solicitarFacturacion(accion, datos = {}, metodo = "GET") {
    const url = new URL("index.php", window.location.href);
    url.searchParams.set("api", "facturacion");
    const opciones = {
        method: metodo,
        headers: {Accept: "application/json"}
    };

    if (metodo === "GET") {
        url.searchParams.set("accion", accion);
        Object.entries(datos).forEach(([clave, valor]) => {
            if (valor !== null && valor !== undefined && String(valor) !== "") {
                url.searchParams.set(clave, String(valor));
            }
        });
    } else {
        opciones.headers["Content-Type"] = "application/json";
        opciones.headers["X-CSRF-Token"] = csrfToken;
        opciones.body = JSON.stringify({...datos, accion});
    }

    const respuesta = await fetch(url.toString(), opciones);
    let resultado;
    try {
        resultado = await respuesta.json();
    } catch (error) {
        throw new Error("El servidor devolvió una respuesta no válida.");
    }

    if (!respuesta.ok || !resultado || resultado.ok === false
        || resultado.success === false || resultado.error === true) {
        throw new Error(
            resultado?.mensaje || resultado?.message || "No se pudo completar la operación."
        );
    }

    return resultado;
}

// ==========================================
// FORMATO DE LEMPIRAS
// ==========================================

function moneda(valor) {

    return "L. " + Number(valor).toLocaleString("es-HN", {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    });

}

// ==========================================
// CÁLCULOS DE FACTURACIÓN
// ==========================================

function totalPagado(idFactura) {
    const factura = facturas.find(item => item.id === idFactura);
    return factura ? factura.totalPagado : 0;

}

function saldoFactura(factura) {

    return Math.max(0, factura.total - totalPagado(factura.id));

}

function estadoReal(factura) {
    return factura.estado;

}

async function cargarFacturas() {
    const mensajeFacturas = document.getElementById("mensajeFacturas");
    mensajeFacturas.textContent = "";
    tablaFacturas.innerHTML = `
        <tr><td colspan="8" class="text-center py-4">Cargando facturas...</td></tr>
    `;

    try {
        const resultado = await solicitarFacturacion("listar");
        if (!Array.isArray(resultado.data)) {
            throw new Error("La lista de facturas recibida no es válida.");
        }

        facturas = resultado.data.map(factura => ({
            id: Number(factura.id_factura),
            idCita: Number(factura.id_cita),
            fecha: String(factura.fecha_factura),
            total: Number(factura.total),
            totalPagado: Number(factura.total_pagado || 0),
            saldoPendiente: Number(factura.saldo_pendiente || 0),
            estado: String(factura.estado)
        }));
        mostrarFacturas();
        actualizarSelectorCitasFacturables();
    } catch (error) {
        facturas = [];
        tablaFacturas.innerHTML = `
            <tr>
                <td colspan="8" class="text-center text-danger py-4">
                    No se pudieron cargar las facturas.
                </td>
            </tr>
        `;
        mensajeFacturas.textContent = error.message;
        actualizarSelectorFacturas();
        for (const id of ["totalFacturado", "totalRecaudado", "saldoPendiente", "cantidadFacturas"]) {
            document.getElementById(id).textContent = "—";
        }
    }
}

function estadoInicialFactura(cita) {
    if (!["Pendiente", "Confirmada", "Atendida"].includes(cita.estado)) {
        throw new Error("Solo se pueden facturar citas pendientes, confirmadas o atendidas.");
    }

    return "Pendiente";
}

async function obtenerCitasPorEstado(estado) {
    const citas = [];
    let pagina = 1;
    let paginas = 1;

    do {
        const parametros = new URLSearchParams({
            api: "citas",
            accion: "agenda",
            pagina: String(pagina),
            estado
        });
        const respuesta = await fetch("index.php?" + parametros.toString(), {
            headers: {Accept: "application/json"},
            cache: "no-store"
        });
        const resultado = await respuesta.json();

        if (!respuesta.ok || !resultado.success || !resultado.data
            || !Array.isArray(resultado.data.citas)
            || !Number.isInteger(Number(resultado.data.paginas))) {
            throw new Error(resultado.message || "No se pudieron cargar las citas.");
        }

        citas.push(...resultado.data.citas);
        paginas = Number(resultado.data.paginas);
        pagina += 1;
    } while (pagina <= paginas);

    return citas;
}

function actualizarSelectorCitasFacturables() {
    const seleccionAnterior = selectorCitaFactura.value;
    const disponibles = citasFacturables.filter(cita =>
        !facturas.some(factura =>
            factura.idCita === Number(cita.id_cita) && factura.estado !== "Anulada"
        )
    );

    selectorCitaFactura.replaceChildren(new Option("Selecciona una cita", ""));
    disponibles.forEach(cita => {
        const opcion = new Option(
            `#${cita.id_cita} · ${cita.fecha} ${String(cita.hora).slice(0, 5)} · ${cita.paciente} · ${cita.estado}`,
            String(cita.id_cita)
        );
        selectorCitaFactura.appendChild(opcion);
    });

    if (disponibles.some(cita => String(cita.id_cita) === seleccionAnterior)) {
        selectorCitaFactura.value = seleccionAnterior;
    }

    selectorCitaFactura.disabled = disponibles.length === 0;
    if (disponibles.length === 0) {
        selectorCitaFactura.options[0].textContent =
            citasFacturables.length === 0
                ? "No hay citas pendientes, confirmadas o atendidas"
                : "No hay citas disponibles para facturar";
    }
}

async function cargarCitasFacturables() {
    selectorCitaFactura.disabled = true;
    document.getElementById("mensajeCitasFactura").textContent = "";

    try {
        const [pendientes, confirmadas, atendidas] = await Promise.all([
            obtenerCitasPorEstado("Pendiente"),
            obtenerCitasPorEstado("Confirmada"),
            obtenerCitasPorEstado("Atendida")
        ]);
        citasFacturables = [...pendientes, ...confirmadas, ...atendidas].sort((a, b) =>
            String(b.fecha).localeCompare(String(a.fecha))
            || String(b.hora).localeCompare(String(a.hora))
        );
        actualizarSelectorCitasFacturables();
    } catch (error) {
        selectorCitaFactura.replaceChildren(new Option("No se pudieron cargar las citas", ""));
        document.getElementById("mensajeCitasFactura").textContent = error.message;
    }
}

selectorCitaFactura.addEventListener("change", () => {
    const cita = citasFacturables.find(
        elemento => Number(elemento.id_cita) === Number(selectorCitaFactura.value)
    );
    campoEstadoFactura.value = cita ? estadoInicialFactura(cita) : "Pendiente";
});

// ==========================================
// ESCAPAR TEXTO
// ==========================================

function escaparHTML(valor) {

    return String(valor).replace(/[&<>"']/g, function(caracter) {

        return {
            "&": "&amp;",
            "<": "&lt;",
            ">": "&gt;",
            '"': "&quot;",
            "'": "&#039;"
        }[caracter];

    });

}

// ==========================================
// GENERAR FACTURA
// ==========================================

formFactura.addEventListener("submit", async function(evento) {

    evento.preventDefault();

    if (!formFactura.checkValidity()) {
        formFactura.reportValidity();
        return;
    }

    const idCita = Number(
        document.getElementById("facturaCita").value
    );
    const citaSeleccionada = citasFacturables.find(
        cita => Number(cita.id_cita) === idCita
    );

    const fecha = document.getElementById("fechaFactura").value;

    const total = Number(
        document.getElementById("totalFactura").value
    );

    if (!citaSeleccionada) {
        alert("Selecciona una cita pendiente, confirmada o atendida.");
        return;
    }

    const estado = estadoInicialFactura(citaSeleccionada);

    if (total <= 0 || !Number.isFinite(total)) {
        alert("Ingresa un importe válido.");
        return;
    }

    if (facturas.some(f => f.idCita === idCita && f.estado !== "Anulada")) {
        alert("Esta cita ya tiene una factura activa.");
        return;
    }

    const boton = formFactura.querySelector('button[type="submit"]');
    boton.disabled = true;
    try {
        const resultado = await solicitarFacturacion("crear_factura", {
            id_cita: idCita,
            fecha_factura: fecha,
            total,
            estado
        }, "POST");
        formFactura.reset();

        const hoy = new Date();
        document.getElementById("fechaFactura").value = [
            hoy.getFullYear(),
            String(hoy.getMonth() + 1).padStart(2, "0"),
            String(hoy.getDate()).padStart(2, "0")
        ].join("-");
        campoEstadoFactura.value = "Pendiente";

        await cargarFacturas();
        await cargarCitasFacturables();
        mostrarToastFactura(resultado.mensaje || "Factura guardada correctamente.");
    } catch (error) {
        mostrarToastFactura(error.message || "No se pudo guardar la factura.", false);
    } finally {
        boton.disabled = false;
    }

});

// ==========================================
// REGISTRAR PAGO
// ==========================================

formPago.addEventListener("submit", async function(evento) {

    evento.preventDefault();

    if (!formPago.checkValidity()) {
        formPago.reportValidity();
        return;
    }

    const idFactura = Number(selectorFactura.value);

    const factura = facturas.find(f => f.id === idFactura);

    if (!factura || factura.estado === "Anulada") {
        alert("Selecciona una factura válida.");
        return;
    }

    const monto = Number(
        document.getElementById("montoPago").value
    );

    const saldo = saldoFactura(factura);

    if (!Number.isFinite(monto) || monto <= 0) {
        alert("Ingresa un monto válido.");
        return;
    }

    if (monto > saldo + 0.000001) {
        alert("El pago supera el saldo pendiente de la factura.");
        return;
    }

    const boton = formPago.querySelector('button[type="submit"]');
    boton.disabled = true;
    try {
        const resultado = await solicitarFacturacion("registrar_pago", {
            id_factura: idFactura,
            fecha_pago: document.getElementById("fechaPago").value,
            monto,
            metodo_pago: document.getElementById("metodoPago").value
        }, "POST");
        formPago.reset();

        const hoy = new Date();
        document.getElementById("fechaPago").value = [
            hoy.getFullYear(),
            String(hoy.getMonth() + 1).padStart(2, "0"),
            String(hoy.getDate()).padStart(2, "0")
        ].join("-");

        await cargarFacturas();
        mostrarToastFactura(resultado.mensaje || "Pago registrado correctamente.");
    } catch (error) {
        mostrarToastFactura(error.message || "No se pudo registrar el pago.", false);
    } finally {
        boton.disabled = false;
    }

});

// ==========================================
// ACTUALIZAR SELECTOR DE FACTURAS
// ==========================================

function actualizarSelectorFacturas() {

    const seleccionAnterior = selectorFactura.value;

    const disponibles = facturas.filter(f =>
        f.estado !== "Anulada" && saldoFactura(f) > 0
    );

    selectorFactura.innerHTML =
        '<option value="">Selecciona una factura</option>';

    disponibles.forEach(f => {

        const opcion = document.createElement("option");

        opcion.value = f.id;

        opcion.textContent =
            "Factura #" + f.id + " · " +
            moneda(saldoFactura(f)) + " pendiente";

        selectorFactura.appendChild(opcion);

    });

    if (disponibles.some(f => String(f.id) === seleccionAnterior)) {
        selectorFactura.value = seleccionAnterior;
    }

    actualizarSaldoSeleccionado();

}

// ==========================================
// MOSTRAR SALDO SELECCIONADO
// ==========================================

function actualizarSaldoSeleccionado() {

    const factura = facturas.find(
        f => f.id === Number(selectorFactura.value)
    );

    const texto = document.getElementById("saldoDisponible");

    if (!factura) {

        texto.textContent =
            "Selecciona una factura para consultar su saldo.";

        return;

    }

    texto.textContent =
        "Saldo pendiente: " + moneda(saldoFactura(factura));

    document.getElementById("montoPago").max =
        saldoFactura(factura);

}

selectorFactura.addEventListener(
    "change",
    actualizarSaldoSeleccionado
);

// ==========================================
// INDICADORES
// ==========================================

function actualizarIndicadores() {

    const activas = facturas.filter(f => f.estado !== "Anulada");

    const totalFacturado = activas.reduce(
        (suma, f) => suma + f.total,
        0
    );

    const totalRecaudado = facturas.reduce(
        (suma, factura) => suma + factura.totalPagado,
        0
    );

    const saldo = activas.reduce(
        (suma, f) => suma + saldoFactura(f),
        0
    );

    document.getElementById("totalFacturado").textContent =
        moneda(totalFacturado);

    document.getElementById("totalRecaudado").textContent =
        moneda(totalRecaudado);

    document.getElementById("saldoPendiente").textContent =
        moneda(saldo);

    document.getElementById("cantidadFacturas").textContent =
        facturas.length;

}

// ==========================================
// MOSTRAR FACTURAS
// ==========================================

function mostrarFacturas() {

    const filtro = filtroEstado.value;

    const resultados = facturas.filter(f => {

        const estado = estadoReal(f);

        return !filtro || estado === filtro;

    }).sort((a, b) => b.id - a.id);

    if (resultados.length === 0) {

        tablaFacturas.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="empty-billing">
                        <i class="bi bi-receipt"></i>
                        <p class="mt-2 mb-0">
                            No hay facturas para mostrar.
                        </p>
                    </div>
                </td>
            </tr>
        `;

    } else {

        tablaFacturas.innerHTML = resultados.map(f => {

            const pagado = totalPagado(f.id);

            const saldo = saldoFactura(f);

            const estado = estadoReal(f);

            return `

                <tr>

                    <td>
                        <strong>#${f.id}</strong>
                    </td>

                    <td>#${f.idCita}</td>

                    <td>${escaparHTML(f.fecha)}</td>

                    <td class="money">${moneda(f.total)}</td>

                    <td class="money">${moneda(pagado)}</td>

                    <td class="money">${moneda(saldo)}</td>

                    <td>
                        <span class="billing-status status-${estado.toLowerCase()}">
                            ${escaparHTML(estado)}
                        </span>
                    </td>

                    <td>
                        <div class="billing-actions">

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary"
                                onclick="verFactura(${f.id})"
                                title="Ver e imprimir">

                                <i class="bi bi-printer"></i>

                            </button>

                            <button
                                type="button"
                                class="btn btn-sm btn-outline-danger"
                                onclick="anularFactura(${f.id})"
                                title="Anular factura"
                                ${estado === "Anulada" ? "disabled" : ""}>

                                <i class="bi bi-x-circle"></i>

                            </button>

                        </div>
                    </td>

                </tr>

            `;

        }).join("");

    }

    actualizarIndicadores();

    actualizarSelectorFacturas();

}

// ==========================================
// VER DETALLE DE FACTURA
// ==========================================

function verFactura(id) {

    const factura = facturas.find(f => f.id === id);

    if (!factura) return;

    const pagado = totalPagado(id);

    const saldo = saldoFactura(factura);

    document.getElementById("detalleNumero").textContent =
        "#" + factura.id;

    document.getElementById("detalleFecha").textContent =
        factura.fecha;

    document.getElementById("detalleCita").textContent =
        "#" + factura.idCita;

    document.getElementById("detalleEstado").textContent =
        estadoReal(factura);

    document.getElementById("detalleTotal").textContent =
        moneda(factura.total);

    document.getElementById("detalleGranTotal").textContent =
        moneda(factura.total);

    document.getElementById("detallePagado").textContent =
        moneda(pagado);

    document.getElementById("detalleSaldo").textContent =
        moneda(saldo);

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalDetalle")
    ).show();

}

// ==========================================
// ANULAR FACTURA
// ==========================================

function anularFactura(id) {

    const factura = facturas.find(f => f.id === id);

    if (!factura) return;

    if (totalPagado(id) > 0) {
        mostrarToastFactura(
            "No se puede anular esta factura porque ya tiene pagos registrados.",
            false
        );
        return;
    }

    facturaPendienteAnular = id;
    document.getElementById("mensajeConfirmarAnulacion").textContent =
        "¿Deseas anular la factura #" + id + "?";
    bootstrap.Modal.getOrCreateInstance(modalConfirmarAnulacion).show();
}

async function confirmarAnulacionFactura() {
    if (facturaPendienteAnular === null) return;

    const id = facturaPendienteAnular;
    botonConfirmarAnulacion.disabled = true;
    try {
        await solicitarFacturacion("cambiar_estado", {
            id_factura: id,
            estado: "Anulada"
        }, "POST");
        bootstrap.Modal.getOrCreateInstance(modalConfirmarAnulacion).hide();
        await cargarFacturas();
        mostrarToastFactura("Factura #" + id + " anulada correctamente.");
    } catch (error) {
        bootstrap.Modal.getOrCreateInstance(modalConfirmarAnulacion).hide();
        mostrarToastFactura(error.message || "No se pudo anular la factura.", false);
    } finally {
        botonConfirmarAnulacion.disabled = false;
    }
}

modalConfirmarAnulacion.addEventListener("hidden.bs.modal", () => {
    facturaPendienteAnular = null;
});

botonConfirmarAnulacion.addEventListener("click", confirmarAnulacionFactura);

// ==========================================
// FILTRO
// ==========================================

filtroEstado.addEventListener("change", mostrarFacturas);

// ==========================================
// INICIALIZAR
// ==========================================

(async function inicializarFacturacion() {
   await cargarFacturas();
   await cargarCitasFacturables();
})();

</script>

</body>
</html>
