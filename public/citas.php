<?php
require_once dirname(__DIR__) . '/views/sesion.php';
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
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261207-electric">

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

        .appointment-loading {
            text-align: center;
            padding: 25px;
            color: #8492a5;
        }
    </style>
</head>

<body>

<div class="app-container">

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

                <?php require dirname(__DIR__) . '/views/menu_usuario.php'; ?>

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
                                <div class="appointment-loading">
                                    <i class="bi bi-arrow-repeat"></i>
                                    <p class="mt-2 mb-0">Cargando citas...</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>

                </table>

            </div>

            <div class="demo-notice mt-4">
                <i class="bi bi-info-circle"></i>
                Las citas se consultan y guardan en la base de datos.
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

                <input type="hidden" id="idCitaEditar" value="">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="identidadPaciente" class="form-label">Número de identidad del paciente *</label>
                            <input type="text" id="identidadPaciente" class="form-control"
                                   maxlength="15" required placeholder="0000-0000-00000" autocomplete="off">
                            <div id="resultadoPaciente" class="form-text" aria-live="polite">Escribe la identidad para buscar al paciente.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="colegiadoMedico" class="form-label">Número de colegiado del médico *</label>
                            <input type="text" id="colegiadoMedico" class="form-control"
                                   maxlength="50" required placeholder="Número de colegiado" autocomplete="off">
                            <div id="resultadoMedico" class="form-text" aria-live="polite">Escribe el colegiado para buscar al médico.</div>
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
                                Estado de la cita
                            </label>

                            <select id="estadoCita" class="form-select" disabled>
                                <option value="Pendiente" selected>Pendiente</option>
                                <option value="Confirmada">Confirmada</option>
                                <option value="Cancelada">Cancelada</option>
                                <option value="Atendida">Atendida</option>
                            </select>

                            <small class="text-muted">
                                El estado se administra desde las acciones de la tabla.
                            </small>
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

                    <button type="submit" id="btnGuardarCita" class="btn btn-success">
                        <i class="bi bi-check-lg"></i>
                        Guardar cita
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/api.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    // ==========================================
    // VARIABLES
    // ==========================================

    let citas = [];

    const formulario = document.getElementById("formCita");
    const tabla = document.getElementById("tablaCitas");
    const buscador = document.getElementById("buscarCita");
    const filtroEstado = document.getElementById("filtroEstado");
    const filtroFecha = document.getElementById("filtroFecha");
    const botonGuardar = document.getElementById("btnGuardarCita");

    const hoy = obtenerFechaLocal();

    // ==========================================
    // FECHA LOCAL
    // ==========================================

    function obtenerFechaLocal() {
        const fecha = new Date();
        const anio = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, "0");
        const dia = String(fecha.getDate()).padStart(2, "0");

        return `${anio}-${mes}-${dia}`;
    }

    // ==========================================
    // NUEVA CITA
    // ==========================================

    window.nuevaCita = function () {

        formulario.reset();

        document.getElementById("idCitaEditar").value = "";

        document.getElementById("tituloModalCita").textContent =
            "Registrar nueva cita";

        document.getElementById("estadoCita").value = "Pendiente";
        document.getElementById("resultadoPaciente").textContent = "Escribe la identidad para buscar al paciente.";
        document.getElementById("resultadoMedico").textContent = "Escribe el colegiado para buscar al médico.";

        botonGuardar.innerHTML = `
            <i class="bi bi-check-lg"></i>
            Guardar cita
        `;
    };

    // ==========================================
    // EDITAR CITA
    // ==========================================

    window.editarCita = function (id) {

        const cita = citas.find(item => item.id === Number(id));

        if (!cita) {
            alert("No se encontró la cita seleccionada.");
            return;
        }

        formulario.reset();

        document.getElementById("idCitaEditar").value = cita.id;
        document.getElementById("identidadPaciente").value = cita.identidadPaciente || "";
        document.getElementById("colegiadoMedico").value = cita.colegiadoMedico || "";
        document.getElementById("resultadoPaciente").textContent = cita.paciente || "Paciente";
        document.getElementById("resultadoMedico").textContent = `${cita.medico || "Médico"}${cita.especialidad ? " · " + cita.especialidad : ""}`;
        document.getElementById("fechaCita").value = cita.fecha;
        document.getElementById("horaInicio").value = cita.hora.substring(0, 5);
        document.getElementById("horaFin").value = cita.horaFin.substring(0, 5);
        document.getElementById("motivo").value = cita.motivo || "";
        document.getElementById("estadoCita").value = cita.estado;

        document.getElementById("tituloModalCita").textContent =
            "Editar cita #" + cita.id;

        botonGuardar.innerHTML = `
            <i class="bi bi-pencil-square"></i>
            Guardar cambios
        `;

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalCita")
        ).show();
    };

    // ==========================================
    // CAMBIAR ESTADO
    // ==========================================

    window.cambiarEstado = async function (id, nuevoEstado) {

        const cita = citas.find(item => item.id === Number(id));

        if (!cita) {
            alert("No se encontró la cita.");
            return;
        }

        if (!confirm(
            `¿Deseas cambiar el estado de la cita #${id} a ${nuevoEstado}?`
        )) {
            return;
        }

        try {

            const respuesta = await AppApi.request(
                "citas",
                {
                    accion: "actualizar_estado",
                    id_cita: Number(id),
                    estado: nuevoEstado
                },
                { method: "POST" }
            );

            if (!respuesta || respuesta.success !== true) {
                throw new Error(
                    respuesta?.message || "No se pudo actualizar el estado."
                );
            }

            await cargarCitas();

            alert("Estado actualizado correctamente.");

        } catch (error) {

            console.error("Error al cambiar el estado:", error);

            alert(
                error.message || "No se pudo actualizar el estado."
            );
        }
    };

    // ==========================================
    // ELIMINAR CITA
    // ==========================================

    window.eliminarCita = async function (id) {

        const cita = citas.find(item => item.id === Number(id));

        if (!cita) {
            alert("No se encontró la cita.");
            return;
        }

        if (!confirm(
            `¿Estás seguro de eliminar permanentemente la cita #${id} de ${cita.paciente}? Esta acción no se puede deshacer.`
        )) {
            return;
        }

        try {

            const respuesta = await AppApi.request(
                "citas",
                {
                    accion: "eliminar",
                    id_cita: Number(id)
                },
                { method: "POST" }
            );

            if (!respuesta || respuesta.success !== true) {
                throw new Error(
                    respuesta?.message || "No se pudo eliminar la cita."
                );
            }

            await cargarCitas();

            alert("Cita eliminada correctamente.");

        } catch (error) {

            console.error("Error al eliminar la cita:", error);

            alert(
                error.message || "No se pudo eliminar la cita."
            );
        }
    };

    // ==========================================
    // CARGAR CITAS DESDE LA API
    // ==========================================

    async function cargarCitas() {

        tabla.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="appointment-loading">
                        <i class="bi bi-arrow-repeat"></i>
                        <p class="mt-2 mb-0">Consultando base de datos...</p>
                    </div>
                </td>
            </tr>
        `;

        try {

            const respuesta = await AppApi.request(
                "citas",
                { accion: "listar" }
            );

            if (!respuesta || respuesta.success !== true) {
                throw new Error(
                    respuesta?.message || "No se pudieron consultar las citas."
                );
            }

            if (!Array.isArray(respuesta.data)) {
                throw new Error("La API devolvió un listado inválido.");
            }

            citas = respuesta.data.map(cita => ({
                id: Number(cita.id_cita),
                idPaciente: Number(cita.id_paciente),
                idMedico: Number(cita.id_medico),
                identidadPaciente: cita.identidad_paciente || "",
                colegiadoMedico: cita.colegiado_medico || "",
                paciente: cita.paciente || `Paciente #${cita.id_paciente}`,
                medico: cita.medico || `Médico #${cita.id_medico}`,
                especialidad: cita.especialidad || "",
                fecha: String(cita.fecha || ""),
                hora: String(cita.hora || ""),
                horaFin: String(cita.hora_fin || ""),
                motivo: cita.motivo || "",
                estado: cita.estado || "Pendiente"
            }));

            mostrarCitas();

        } catch (error) {

            console.error("Error al cargar las citas:", error);

            tabla.innerHTML = `
                <tr>
                    <td colspan="8">
                        <div class="empty-state text-danger">
                            <i class="bi bi-exclamation-circle"></i>
                            <p class="mt-2 mb-0">
                                No se pudieron cargar las citas.
                            </p>
                            <small>${escaparHTML(error.message)}</small>
                        </div>
                    </td>
                </tr>
            `;
        }
    }

    // ==========================================
    // GUARDAR O EDITAR CITA
    // ==========================================

    // BUSCAR PACIENTE AUTOMÁTICAMENTE POR IDENTIDAD
    const campoIdentidad = document.getElementById("identidadPaciente");
    const resultadoPaciente = document.getElementById("resultadoPaciente");
    let temporizadorPaciente;
    campoIdentidad.addEventListener("input", function () {
        clearTimeout(temporizadorPaciente);
        resultadoPaciente.textContent = "Buscando paciente...";
        temporizadorPaciente = setTimeout(async () => {
            const identidad = campoIdentidad.value.trim();
            if (!identidad) {
                resultadoPaciente.textContent = "Escribe la identidad para buscar al paciente.";
                return;
            }
            try {
                const r = await AppApi.request("citas", { accion: "buscar_paciente", identidad });
                if (!r || r.success !== true || !r.data) throw new Error(r?.message || "Paciente no encontrado.");
                resultadoPaciente.textContent = `Encontrado: ${r.data.nombres} ${r.data.apellidos}${r.data.telefono ? " · " + r.data.telefono : ""}`;
                resultadoPaciente.className = "form-text text-success";
            } catch (e) {
                resultadoPaciente.textContent = e.message || "No se encontró el paciente.";
                resultadoPaciente.className = "form-text text-danger";
            }
        }, 350);
    });

    // BUSCAR MÉDICO AUTOMÁTICAMENTE POR COLEGIADO
    const campoColegiado = document.getElementById("colegiadoMedico");
    const resultadoMedico = document.getElementById("resultadoMedico");
    let temporizadorMedico;
    campoColegiado.addEventListener("input", function () {
        clearTimeout(temporizadorMedico);
        resultadoMedico.textContent = "Buscando médico...";
        temporizadorMedico = setTimeout(async () => {
            const colegiado = campoColegiado.value.trim();
            if (!colegiado) {
                resultadoMedico.textContent = "Escribe el colegiado para buscar al médico.";
                return;
            }
            try {
                const r = await AppApi.request("citas", { accion: "buscar_medico", colegiado });
                if (!r || r.success !== true || !r.data) throw new Error(r?.message || "Médico no encontrado.");
                resultadoMedico.textContent = `Encontrado: ${r.data.nombres} ${r.data.apellidos} · ${r.data.especialidad}`;
                resultadoMedico.className = "form-text text-success";
            } catch (e) {
                resultadoMedico.textContent = e.message || "No se encontró el médico.";
                resultadoMedico.className = "form-text text-danger";
            }
        }, 350);
    });

    formulario.addEventListener("submit", async function (evento) {

        evento.preventDefault();

        if (!formulario.checkValidity()) {
            formulario.reportValidity();
            return;
        }

        const idEditar = document.getElementById("idCitaEditar").value;

        const identidad = document.getElementById("identidadPaciente").value.trim();
        const colegiado = document.getElementById("colegiadoMedico").value.trim();

        const fecha = document.getElementById("fechaCita").value;
        const horaInicio = document.getElementById("horaInicio").value;
        const horaFin = document.getElementById("horaFin").value;
        const motivo = document.getElementById("motivo").value.trim();

        if (fecha < hoy && !idEditar) {
            alert("No puedes registrar una cita en una fecha pasada.");
            return;
        }

        if (horaFin <= horaInicio) {
            alert("La hora de finalización debe ser posterior a la hora de inicio.");
            return;
        }

        botonGuardar.disabled = true;

        botonGuardar.innerHTML = `
            <span class="spinner-border spinner-border-sm me-1"></span>
            Procesando...
        `;

        try {

            const datos = {
                identidad: identidad,
                colegiado: colegiado,
                fecha: fecha,
                hora: horaInicio,
                hora_fin: horaFin,
                motivo: motivo
            };

            if (idEditar) {
                datos.accion = "editar";
                datos.id_cita = Number(idEditar);
            }

            const respuesta = await AppApi.request(
                "citas",
                datos,
                { method: "POST" }
            );

            if (!respuesta || respuesta.success !== true) {
                throw new Error(
                    respuesta?.message || "No se pudo procesar la cita."
                );
            }

            await cargarCitas();

            formulario.reset();

            document.getElementById("idCitaEditar").value = "";

            bootstrap.Modal.getOrCreateInstance(
                document.getElementById("modalCita")
            ).hide();

            alert(
                idEditar
                    ? "Cita actualizada correctamente."
                    : "Cita guardada correctamente."
            );

        } catch (error) {

            console.error("Error al procesar la cita:", error);

            alert(
                error.message || "Ocurrió un error al procesar la cita."
            );

        } finally {

            botonGuardar.disabled = false;

            botonGuardar.innerHTML = `
                <i class="bi bi-check-lg"></i>
                Guardar cita
            `;
        }
    });

    // ==========================================
    // ESCAPAR TEXTO HTML
    // ==========================================

    function escaparHTML(valor) {

        return String(valor ?? "").replace(/[&<>"']/g, function (caracter) {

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

        if (!hora) return "--:--";

        const partes = String(hora).split(":");

        const fecha = new Date();

        fecha.setHours(
            Number(partes[0]),
            Number(partes[1]),
            0,
            0
        );

        return fecha.toLocaleTimeString("es-HN", {
            hour: "2-digit",
            minute: "2-digit",
            hour12: true
        });
    }

    // ==========================================
    // FORMATO DE FECHA
    // ==========================================

    function formatoFecha(fecha) {

        if (!fecha) return "";

        const partes = String(fecha).split("-");

        if (partes.length !== 3) return fecha;

        return `${partes[2]}/${partes[1]}/${partes[0]}`;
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

        const resultados = citas.filter(cita => {

            const coincideTexto = [
                cita.id,
                cita.idPaciente,
                cita.idMedico,
                cita.paciente,
                cita.medico,
                cita.identidadPaciente,
                cita.colegiadoMedico,
                cita.motivo
            ].some(valor =>
                String(valor ?? "").toLowerCase().includes(texto)
            );

            const coincideEstado =
                !estado || cita.estado === estado;

            const coincideFecha =
                !fecha || cita.fecha === fecha;

            return coincideTexto && coincideEstado && coincideFecha;

        }).sort((a, b) => {

            return (a.fecha + a.hora).localeCompare(
                b.fecha + b.hora
            );

        });

        // INDICADORES

        document.getElementById("totalCitas").textContent =
            citas.length;

        document.getElementById("citasPendientes").textContent =
            citas.filter(c => c.estado === "Pendiente").length;

        document.getElementById("citasConfirmadas").textContent =
            citas.filter(c => c.estado === "Confirmada").length;

        document.getElementById("citasCanceladas").textContent =
            citas.filter(c => c.estado === "Cancelada").length;

        // TABLA VACÍA

        if (resultados.length === 0) {

            tabla.innerHTML = `
                <tr>
                    <td colspan="8">
                        <div class="empty-state">
                            <i class="bi bi-calendar2-week"></i>
                            <p class="mt-2 mb-0">
                                ${citas.length === 0
                                    ? "Todavía no hay citas registradas."
                                    : "No se encontraron citas con esos filtros."
                                }
                            </p>
                        </div>
                    </td>
                </tr>
            `;

            return;
        }

        // TABLA CON REGISTROS REALES

        tabla.innerHTML = resultados.map(cita => `

            <tr>

                <td>
                    <strong>#${cita.id}</strong>
                </td>

                <td>
                    ${escaparHTML(cita.paciente)}
                    <small class="d-block text-secondary">${escaparHTML(cita.identidadPaciente)}</small>
                </td>

                <td>
                    ${escaparHTML(cita.medico)}
                    <small class="d-block text-secondary">${escaparHTML(cita.colegiadoMedico)}${cita.especialidad ? " · " + escaparHTML(cita.especialidad) : ""}</small>
                </td>

                <td>
                    ${escaparHTML(formatoFecha(cita.fecha))}
                </td>

                <td>
                    ${escaparHTML(formatoHora(cita.hora))}
                    <small class="d-block text-secondary">
                        hasta ${escaparHTML(formatoHora(cita.horaFin))}
                    </small>
                </td>

                <td>
                    ${escaparHTML(cita.motivo || "No especificado")}
                </td>

                <td>
                    <span class="status-badge ${claseEstado(cita.estado)}">
                        ${escaparHTML(cita.estado)}
                    </span>
                </td>

                <td>
                    <div class="d-flex gap-1 flex-wrap">

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-primary"
                            onclick="editarCita(${cita.id})"
                            title="Editar cita">
                            <i class="bi bi-pencil"></i>
                        </button>

                        ${
                            cita.estado === "Pendiente"
                                ? `
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-success"
                                        onclick="cambiarEstado(${cita.id}, 'Confirmada')"
                                        title="Confirmar cita">
                                        <i class="bi bi-check-circle"></i>
                                    </button>
                                `
                                : ""
                        }

                        ${
                            cita.estado === "Confirmada"
                                ? `
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-info"
                                        onclick="cambiarEstado(${cita.id}, 'Atendida')"
                                        title="Marcar como atendida">
                                        <i class="bi bi-clipboard-check"></i>
                                    </button>
                                `
                                : ""
                        }

                        ${
                            ["Pendiente", "Confirmada"].includes(cita.estado)
                                ? `
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-warning"
                                        onclick="cambiarEstado(${cita.id}, 'Cancelada')"
                                        title="Cancelar cita">
                                        <i class="bi bi-x-circle"></i>
                                    </button>
                                `
                                : ""
                        }

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger"
                            onclick="eliminarCita(${cita.id})"
                            title="Eliminar cita">
                            <i class="bi bi-trash"></i>
                        </button>

                    </div>
                </td>

            </tr>

        `).join("");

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

    cargarCitas();

});
</script>

</body>
</html>