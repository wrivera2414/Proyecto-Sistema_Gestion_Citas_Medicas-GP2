
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Gestión de citas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">

    <style>
        .appointment-summary {
            border: 1px solid #e8edf3;
            background: white;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }

        .appointment-summary .summary-icon {
            width: 42px;
            height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .appointment-summary small {
            color: #8290a3;
        }

        .appointment-summary h4 {
            margin: 5px 0 0;
            color: #243b53;
            font-weight: 750;
        }

        .appointment-summary.blue .summary-icon {
            background: #e8f3ff;
            color: #2878bd;
        }

        .appointment-summary.yellow .summary-icon {
            background: #fff5df;
            color: #c58a1d;
        }

        .appointment-summary.green .summary-icon {
            background: #e6f7ef;
            color: #21965d;
        }

        .appointment-summary.red .summary-icon {
            background: #ffeded;
            color: #d14b4b;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmada {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-cancelada {
            background: #f8d7da;
            color: #842029;
        }

        .status-atendida {
            background: #cfe2ff;
            color: #084298;
        }

        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: #8492a5;
        }

        .empty-state i {
            font-size: 38px;
        }
    </style>
</head>

<body>

<div class="app-container">

    <!-- MENÚ LATERAL -->

    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>

            <div>
                <h4>MediCitas</h4>
                <small>Gestión médica</small>
            </div>
        </div>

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

    <!-- CONTENIDO -->

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Gestión de citas médicas</h5>
                <p>Organiza y administra las citas de los pacientes</p>
            </div>

            <div class="topbar-actions">

                <button class="icon-button" type="button" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="profile">
                    <div class="profile-avatar">JF</div>
                    <div>
                        <strong>Juan Francisco</strong>
                        <small>Administrador</small>
                    </div>
                </div>

            </div>

        </header>

        <section class="section-card">

            <div class="section-header">

                <div>
                    <h5>Agenda de citas</h5>
                    <p>Programa, consulta y administra las citas médicas</p>
                </div>

                <button
                    type="button"
                    class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalCita"
                    onclick="nuevaCita()">

                    <i class="bi bi-plus-lg"></i>
                    Nueva cita

                </button>

            </div>

            <!-- INDICADORES -->

            <div class="row g-3 mb-4">

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary blue">
                        <div class="summary-icon">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <small>Total de citas</small>
                        <h4 id="totalCitas">0</h4>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary yellow">
                        <div class="summary-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <small>Pendientes</small>
                        <h4 id="citasPendientes">0</h4>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary green">
                        <div class="summary-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <small>Confirmadas</small>
                        <h4 id="citasConfirmadas">0</h4>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary red">
                        <div class="summary-icon">
                            <i class="bi bi-x-circle"></i>
                        </div>
                        <small>Canceladas</small>
                        <h4 id="citasCanceladas">0</h4>
                    </div>
                </div>

            </div>

            <!-- FILTROS -->

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <label for="buscarCita" class="form-label">
                        Buscar cita
                    </label>

                    <input
                        type="search"
                        id="buscarCita"
                        class="form-control"
                        placeholder="Buscar por paciente, médico o ID">

                </div>

                <div class="col-md-4">

                    <label for="filtroEstado" class="form-label">
                        Estado
                    </label>

                    <select id="filtroEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Confirmada">Confirmada</option>
                        <option value="Cancelada">Cancelada</option>
                        <option value="Atendida">Atendida</option>
                    </select>

                </div>

                <div class="col-md-4">

                    <label for="filtroFecha" class="form-label">
                        Fecha
                    </label>

                    <input
                        type="date"
                        id="filtroFecha"
                        class="form-control">

                </div>

            </div>

            <!-- TABLA -->

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>PACIENTE</th>
                            <th>MÉDICO</th>
                            <th>FECHA</th>
                            <th>HORARIO</th>
                            <th>MOTIVO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaCitas">

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-calendar2-week"></i>
                                    <p class="mt-2 mb-0">
                                        Todavía no hay citas registradas.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="demo-notice mt-4">
                <i class="bi bi-info-circle"></i>
                Los registros de esta versión son de demostración.
                La conexión con MySQL se realizará posteriormente.
            </div>

        </section>

        <footer class="footer">
            MediCitas © 2026 · Sistema de gestión de citas médicas
        </footer>

    </main>

</div>

<!-- MODAL DE CITAS -->

<div class="modal fade" id="modalCita" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="tituloModalCita">
                        Registrar nueva cita
                    </h5>

                    <small class="text-muted">
                        Completa los datos de la cita médica
                    </small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <form id="formCita">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="idPaciente" class="form-label">
                                ID del paciente *
                            </label>

                            <input
                                type="number"
                                id="idPaciente"
                                class="form-control"
                                min="1"
                                required
                                placeholder="ID del paciente">

                        </div>

                        <div class="col-md-6">

                            <label for="idMedico" class="form-label">
                                ID del médico *
                            </label>

                            <input
                                type="number"
                                id="idMedico"
                                class="form-control"
                                min="1"
                                required
                                placeholder="ID del médico">

                        </div>

                        <div class="col-md-6">

                            <label for="fechaCita" class="form-label">
                                Fecha de la cita *
                            </label>

                            <input
                                type="date"
                                id="fechaCita"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-3">

                            <label for="horaInicio" class="form-label">
                                Hora de inicio *
                            </label>

                            <input
                                type="time"
                                id="horaInicio"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-3">

                            <label for="horaFin" class="form-label">
                                Hora de finalización *
                            </label>

                            <input
                                type="time"
                                id="horaFin"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-12">

                            <label for="motivo" class="form-label">
                                Motivo de la cita
                            </label>

                            <textarea
                                id="motivo"
                                class="form-control"
                                rows="3"
                                maxlength="200"
                                placeholder="Describe el motivo de la cita"></textarea>

                        </div>

                        <div class="col-md-6">

                            <label for="estadoCita" class="form-label">
                                Estado *
                            </label>

                            <select id="estadoCita" class="form-select" required>
                                <option value="Pendiente">Pendiente</option>
                                <option value="Confirmada">Confirmada</option>
                                <option value="Cancelada">Cancelada</option>
                                <option value="Atendida">Atendida</option>
                            </select>

                        </div>

                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i>
                        Guardar cita
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ==========================================
// DATOS TEMPORALES
// ==========================================

let citas = [];
let citaEditando = null;

const formulario = document.getElementById("formCita");
const tabla = document.getElementById("tablaCitas");

const buscador = document.getElementById("buscarCita");
const filtroEstado = document.getElementById("filtroEstado");
const filtroFecha = document.getElementById("filtroFecha");

const hoy = new Date().toISOString().split("T")[0];

// ==========================================
// NUEVA CITA
// ==========================================

function nuevaCita() {

    citaEditando = null;

    formulario.reset();

    document.getElementById("tituloModalCita").textContent =
        "Registrar nueva cita";

    document.getElementById("estadoCita").value = "Pendiente";

}

// ==========================================
// GUARDAR CITA
// ==========================================

formulario.addEventListener("submit", function(evento) {

    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const idPaciente = Number(
        document.getElementById("idPaciente").value
    );

    const idMedico = Number(
        document.getElementById("idMedico").value
    );

    const fecha = document.getElementById("fechaCita").value;

    const horaInicio = document.getElementById("horaInicio").value;

    const horaFin = document.getElementById("horaFin").value;

    const motivo = document.getElementById("motivo").value.trim();

    const estado = document.getElementById("estadoCita").value;

    if (fecha < hoy) {
        alert("No puedes registrar una cita en una fecha pasada.");
        return;
    }

    if (horaFin <= horaInicio) {
        alert("La hora de finalización debe ser posterior a la hora de inicio.");
        return;
    }

    // Evitar que el mismo médico tenga dos citas
    // en el mismo horario.

    const conflicto = citas.some(c => {

        if (c.id === citaEditando) return false;

        if (c.idMedico !== idMedico || c.fecha !== fecha) {
            return false;
        }

        if (c.estado === "Cancelada") return false;

        return horaInicio < c.horaFin && horaFin > c.horaInicio;

    });

    if (conflicto) {
        alert("El médico ya tiene una cita registrada en ese horario.");
        return;
    }

    const cita = {

        id: citaEditando || generarIdCita(),

        idPaciente: idPaciente,

        idMedico: idMedico,

        fecha: fecha,

        hora: horaInicio,

        horaFin: horaFin,

        motivo: motivo,

        estado: estado

    };

    if (citaEditando) {

        citas = citas.map(c =>
            c.id === citaEditando ? cita : c
        );

    } else {

        citas.push(cita);

    }

    formulario.reset();

    citaEditando = null;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalCita")
    ).hide();

    mostrarCitas();

});

// ==========================================
// GENERAR ID
// ==========================================

function generarIdCita() {

    if (citas.length === 0) return 1;

    return Math.max(...citas.map(c => c.id)) + 1;

}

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
// FORMATO DE HORA
// ==========================================

function formatoHora(hora) {

    const [horas, minutos] = hora.split(":");

    const fecha = new Date();

    fecha.setHours(Number(horas), Number(minutos));

    return fecha.toLocaleTimeString("es-HN", {
        hour: "2-digit",
        minute: "2-digit",
        hour12: true
    });

}

// ==========================================
// ESTADO VISUAL
// ==========================================

function claseEstado(estado) {

    const clases = {

        "Pendiente": "status-pendiente",

        "Confirmada": "status-confirmada",

        "Cancelada": "status-cancelada",

        "Atendida": "status-atendida"

    };

    return clases[estado] || "status-pendiente";

}

// ==========================================
// MOSTRAR CITAS
// ==========================================

function mostrarCitas() {

    const texto = buscador.value.trim().toLowerCase();

    const estado = filtroEstado.value;

    const fecha = filtroFecha.value;

    const resultados = citas.filter(c => {

        const coincideTexto =

            String(c.id).includes(texto) ||

            String(c.idPaciente).includes(texto) ||

            String(c.idMedico).includes(texto) ||

            c.motivo.toLowerCase().includes(texto);

        const coincideEstado =
            !estado || c.estado === estado;

        const coincideFecha =
            !fecha || c.fecha === fecha;

        return coincideTexto && coincideEstado && coincideFecha;

    }).sort((a, b) => {

        return (a.fecha + a.hora).localeCompare(b.fecha + b.hora);

    });

    // Indicadores

    document.getElementById("totalCitas").textContent =
        citas.length;

    document.getElementById("citasPendientes").textContent =
        citas.filter(c => c.estado === "Pendiente").length;

    document.getElementById("citasConfirmadas").textContent =
        citas.filter(c => c.estado === "Confirmada").length;

    document.getElementById("citasCanceladas").textContent =
        citas.filter(c => c.estado === "Cancelada").length;

    // Tabla

    if (resultados.length === 0) {

        tabla.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="empty-state">
                        <i class="bi bi-calendar2-week"></i>
                        <p class="mt-2 mb-0">
                            No se encontraron citas.
                        </p>
                    </div>
                </td>
            </tr>
        `;

        return;

    }

    tabla.innerHTML = resultados.map(c => `

        <tr>

            <td>
                <strong>#${c.id}</strong>
            </td>

            <td>
                Paciente #${c.idPaciente}
            </td>

            <td>
                Médico #${c.idMedico}
            </td>

            <td>
                ${escaparHTML(c.fecha)}
            </td>

            <td>
                ${formatoHora(c.hora)}
                <small class="d-block text-secondary">
                    hasta ${formatoHora(c.horaFin)}
                </small>
            </td>

            <td>
                ${escaparHTML(c.motivo || "No especificado")}
            </td>

            <td>
                <span class="status-badge ${claseEstado(c.estado)}">
                    ${escaparHTML(c.estado)}
                </span>
            </td>

            <td>

                <div class="d-flex gap-1">

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary"
                        onclick="editarCita(${c.id})"
                        title="Editar">

                        <i class="bi bi-pencil"></i>

                    </button>

                    <button
                        type="button"
                        class="btn btn-sm btn-outline-danger"
                        onclick="eliminarCita(${c.id})"
                        title="Eliminar">

                        <i class="bi bi-trash"></i>

                    </button>

                </div>

            </td>

        </tr>

    `).join("");

}

// ==========================================
// EDITAR CITA
// ==========================================

function editarCita(id) {

    const cita = citas.find(c => c.id === id);

    if (!cita) return;

    citaEditando = id;

    document.getElementById("idPaciente").value = cita.idPaciente;

    document.getElementById("idMedico").value = cita.idMedico;

    document.getElementById("fechaCita").value = cita.fecha;

    document.getElementById("horaInicio").value = cita.hora;

    document.getElementById("horaFin").value = cita.horaFin;

    document.getElementById("motivo").value = cita.motivo;

    document.getElementById("estadoCita").value = cita.estado;

    document.getElementById("tituloModalCita").textContent =
        "Editar cita #" + cita.id;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalCita")
    ).show();

}

// ==========================================
// ELIMINAR CITA
// ==========================================

function eliminarCita(id) {

    if (!confirm("¿Deseas eliminar esta cita?")) return;

    citas = citas.filter(c => c.id !== id);

    mostrarCitas();

}

// ==========================================
// EVENTOS DE FILTROS
// ==========================================

buscador.addEventListener("input", mostrarCitas);

filtroEstado.addEventListener("change", mostrarCitas);

filtroFecha.addEventListener("change", mostrarCitas);

// ==========================================
// INICIALIZAR
// ==========================================

mostrarCitas();

</script>

</body>
</html>
