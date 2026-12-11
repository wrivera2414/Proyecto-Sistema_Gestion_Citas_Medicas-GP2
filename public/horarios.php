
<?php
require_once dirname(__DIR__) . '/views/sesion.php';
exigirRoles(['Administrador', 'Medico']);
$esAdministrador = esAdministrador();
$esMedico = $rolCodigo === 'Medico';

$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <title>MediCitas | Horarios médicos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261207-electric">

    <style>
        .schedule-stat {
            background: #fff;
            border: 1px solid #e9edf3;
            border-radius: 13px;
            padding: 20px;
            height: 100%;
        }

        .schedule-stat .stat-icon {
            width: 43px;
            height: 43px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 11px;
            font-size: 20px;
            margin-bottom: 12px;
            background: #e8f3ff;
            color: #2477ba;
        }

        .schedule-stat small {
            color: #8290a3;
        }

        .schedule-stat h4 {
            color: #263d55;
            font-weight: 750;
            margin: 5px 0 0;
        }

        .day-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #e8f3ff;
            color: #17669c;
            font-size: 12px;
            font-weight: 650;
        }

        .schedule-time {
            font-weight: 650;
            color: #263d55;
            white-space: nowrap;
        }

        .schedule-empty {
            text-align: center;
            padding: 40px 15px;
            color: #8492a5;
        }

        .schedule-empty i {
            font-size: 38px;
        }

        .schedule-info {
            background: #f1f7fc;
            color: #52718c;
            padding: 13px 15px;
            border-radius: 10px;
            font-size: 13px;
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

            <?php if (in_array($rolCodigo, ['Administrador', 'Recepcionista'], true)): ?>
                <a href="pacientes.php"
                   class="menu-link <?= $paginaActual === 'pacientes.php' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i>
                    <span>Pacientes</span>
                </a>
            <?php endif; ?>

            <?php if ($rolCodigo === 'Administrador'): ?>
                <a href="medicos.php"
                   class="menu-link <?= $paginaActual === 'medicos.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-badge"></i>
                    <span>Médicos</span>
                </a>
            <?php endif; ?>

            <?php if (in_array($rolCodigo, ['Administrador', 'Medico'], true)): ?>
                <a href="horarios.php"
                   class="menu-link <?= $paginaActual === 'horarios.php' ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Horarios médicos</span>
                </a>
            <?php endif; ?>

            <?php if ($rolCodigo === 'Administrador'): ?>
                <a href="especialidades.php"
                   class="menu-link <?= $paginaActual === 'especialidades.php' ? 'active' : '' ?>">
                    <i class="bi bi-clipboard2-pulse"></i>
                    <span>Especialidades</span>
                </a>
            <?php endif; ?>

            <?php if (in_array($rolCodigo, ['Administrador', 'Medico'], true)): ?>
                <a href="consultas.php"
                   class="menu-link <?= $paginaActual === 'consultas.php' ? 'active' : '' ?>">
                    <i class="bi bi-clipboard2-heart"></i>
                    <span>Consultas</span>
                </a>
            <?php endif; ?>

            <?php if (in_array($rolCodigo, ['Administrador', 'Recepcionista', 'Medico'], true)): ?>
                <a href="citas.php"
                   class="menu-link <?= $paginaActual === 'citas.php' ? 'active' : '' ?>">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Citas médicas</span>
                </a>
            <?php endif; ?>

            <?php if ($rolCodigo === 'Administrador'): ?>
                <a href="facturacion.php"
                   class="menu-link <?= $paginaActual === 'facturacion.php' ? 'active' : '' ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Facturación</span>
                </a>
            <?php endif; ?>

        </nav>

        <div class="sidebar-footer">
            <div class="user-avatar">JF</div>
            <div>
                <strong>Administrador</strong>
                <small>Panel de gestión</small>
            </div>
        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5><?= $esMedico ? 'Mi horario médico' : 'Horarios médicos' ?></h5>
                <p><?= $esMedico ? 'Consulta tu disponibilidad laboral' : 'Administra los días y las horas de atención de los médicos' ?></p>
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
                    <h5>Agenda de disponibilidad</h5>
                    <p><?= $esMedico ? 'Consulta los días y horas asignados a tu perfil' : 'Define los horarios de atención por médico y día de la semana' ?></p>
                </div>

                <?php if ($esAdministrador): ?>
                    <button
                        type="button"
                        class="btn-primary-custom"
                        data-bs-toggle="modal"
                        data-bs-target="#modalHorario"
                        onclick="nuevoHorario()">

                        <i class="bi bi-plus-lg"></i>
                        Nuevo horario

                    </button>
                <?php endif; ?>

            </div>

            <!-- INDICADORES -->

            <div class="row g-3 mb-4">

                <div class="col-md-4">
                    <div class="schedule-stat">
                        <div class="stat-icon">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <small>Horarios registrados</small>
                        <h4 id="totalHorarios">0</h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="schedule-stat">
                        <div class="stat-icon">
                            <i class="bi bi-person-badge"></i>
                        </div>
                        <small>Médicos con horario</small>
                        <h4 id="totalMedicos">0</h4>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="schedule-stat">
                        <div class="stat-icon">
                            <i class="bi bi-clock"></i>
                        </div>
                        <small>Horas programadas por semana</small>
                        <h4 id="totalHoras">0 h</h4>
                    </div>
                </div>

            </div>

            <!-- FILTROS -->

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label for="buscarHorario" class="form-label">
                        Buscar por médico
                    </label>

                    <input
                        type="search"
                        id="buscarHorario"
                        class="form-control"
                        placeholder="Buscar por nombre, especialidad o colegiado">
                </div>

                <div class="col-md-6">
                    <label for="filtroDia" class="form-label">
                        Filtrar por día
                    </label>

                    <select id="filtroDia" class="form-select">
                        <option value="">Todos los días</option>
                        <option value="Lunes">Lunes</option>
                        <option value="Martes">Martes</option>
                        <option value="Miércoles">Miércoles</option>
                        <option value="Jueves">Jueves</option>
                        <option value="Viernes">Viernes</option>
                        <option value="Sábado">Sábado</option>
                        <option value="Domingo">Domingo</option>
                    </select>
                </div>

            </div>

            <!-- TABLA -->

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>MÉDICO</th>
                            <th>FECHA DE ATENCIÓN</th>
                            <th>DÍA</th>
                            <th>HORA DE INICIO</th>
                            <th>HORA DE FINALIZACIÓN</th>
                            <th>DURACIÓN</th>
                            <th><?= $esAdministrador ? 'ACCIONES' : 'ACCESO' ?></th>
                        </tr>
                    </thead>

                    <tbody id="tablaHorarios">

                        <tr>
                            <td colspan="8">
                                <div class="schedule-empty">
                                    <i class="bi bi-calendar2-week"></i>
                                    <p class="mt-2 mb-0">
                                        Todavía no hay horarios registrados.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <div class="schedule-info mt-3">
                <i class="bi bi-info-circle"></i>
                Deja la fecha vacía para definir una disponibilidad semanal recurrente.
                Si eliges una fecha, el horario se registrará solo para ese día.
            </div>

        </section>

        <footer class="footer">
            MediCitas © 2026 · Sistema de gestión de citas médicas
        </footer>

    </main>

</div>

<!-- MODAL DE HORARIOS -->

<div class="modal fade" id="modalHorario" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="tituloModalHorario">
                        Registrar horario médico
                    </h5>
                    <small class="text-muted">
                        Configura la disponibilidad del profesional
                    </small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <form id="formHorario">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="idMedico" class="form-label">
                                Médico *
                            </label>

                            <select id="idMedico" class="form-select" required disabled>
                                <option value="">Cargando médicos...</option>
                            </select>

                            <small class="text-muted">
                                Selecciona por nombre; el identificador se asigna automáticamente.
                            </small>

                        </div>

                        <div class="col-md-6">

                            <label for="diaSemana" class="form-label">
                                Día de la semana *
                            </label>

                            <select id="diaSemana" class="form-select" required>
                                <option value="">Selecciona un día</option>
                                <option value="Lunes">Lunes</option>
                                <option value="Martes">Martes</option>
                                <option value="Miércoles">Miércoles</option>
                                <option value="Jueves">Jueves</option>
                                <option value="Viernes">Viernes</option>
                                <option value="Sábado">Sábado</option>
                                <option value="Domingo">Domingo</option>
                            </select>

                        </div>

                        <div class="col-md-6">

                            <label for="fechaAtencion" class="form-label">
                                Fecha de atención
                            </label>

                            <input
                                type="date"
                                id="fechaAtencion"
                                class="form-control">

                            <small class="text-muted">
                                Opcional. Solo se permiten fechas desde hoy hasta el final del año actual.
                            </small>

                        </div>

                        <div class="col-md-6">

                            <label for="horaInicio" class="form-label">
                                Hora de inicio *
                            </label>

                            <input
                                type="time"
                                id="horaInicio"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-6">

                            <label for="horaFin" class="form-label">
                                Hora de finalización *
                            </label>

                            <input
                                type="time"
                                id="horaFin"
                                class="form-control"
                                required>

                        </div>

                    </div>

                    <div class="schedule-info mt-4">
                        <i class="bi bi-exclamation-circle"></i>
                        La hora de finalización debe ser posterior a la hora de inicio.
                        No se permiten horarios superpuestos para el mismo médico y fecha.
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
                        Guardar horario
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div
    class="modal fade"
    id="modalConfirmarEliminarHorario"
    tabindex="-1"
    aria-labelledby="tituloConfirmarEliminarHorario"
    aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloConfirmarEliminarHorario">
                    Eliminar horario
                </h5>
                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-1">¿Deseas eliminar este horario médico?</p>
                <small class="text-muted" id="referenciaHorarioEliminar"></small>
            </div>
            <div class="modal-footer">
                <button
                    type="button"
                    class="btn btn-light"
                    data-bs-dismiss="modal">
                    Cancelar
                </button>
                <button
                    type="button"
                    class="btn btn-danger"
                    id="btnConfirmarEliminarHorario"
                    onclick="confirmarEliminarHorario()">
                    <i class="bi bi-trash"></i>
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div
        id="toastHorarios"
        class="toast text-bg-success border-0"
        role="status"
        aria-live="polite"
        aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="mensajeToastHorarios"></div>
            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
                aria-label="Cerrar">
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let horarios = [];
let medicosDisponibles = [];
let horarioEditando = null;
let horarioPendienteEliminar = null;

const formulario = document.getElementById("formHorario");
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";
const puedeGestionarHorarios = <?= $esAdministrador ? 'true' : 'false' ?>;
const tabla = document.getElementById("tablaHorarios");
const buscador = document.getElementById("buscarHorario");
const filtroDia = document.getElementById("filtroDia");
const selectMedico = document.getElementById("idMedico");
const selectDia = document.getElementById("diaSemana");
const inputFecha = document.getElementById("fechaAtencion");
const modalConfirmarEliminar = document.getElementById("modalConfirmarEliminarHorario");
const botonConfirmarEliminar = document.getElementById("btnConfirmarEliminarHorario");

function actualizarRangoFecha() {
    const hoy = new Date();
    const año = hoy.getFullYear();
    const fechaMinima = [
        año,
        String(hoy.getMonth() + 1).padStart(2, "0"),
        String(hoy.getDate()).padStart(2, "0")
    ].join("-");

    inputFecha.min = fechaMinima;
    inputFecha.max = `${año}-12-31`;
}

function validarFechaAtencion() {
    actualizarRangoFecha();

    if (!inputFecha.value) {
        inputFecha.setCustomValidity("");
        return;
    }

    if (inputFecha.value < inputFecha.min) {
        inputFecha.setCustomValidity("La fecha de atención no puede ser anterior a hoy.");
    } else if (inputFecha.value > inputFecha.max) {
        inputFecha.setCustomValidity("La fecha de atención no puede superar el año actual.");
    } else {
        inputFecha.setCustomValidity("");
    }
}

function mostrarMensajeHorario(mensaje, eliminado = false) {
    const toast = document.getElementById("toastHorarios");
    document.getElementById("mensajeToastHorarios").textContent = mensaje;
    toast.classList.remove("text-bg-success", "text-bg-danger");
    toast.classList.add(eliminado ? "text-bg-danger" : "text-bg-success");
    bootstrap.Toast.getOrCreateInstance(toast, { delay: 3000 }).show();
}

async function leerRespuesta(respuesta) {
    let resultado;

    try {
        resultado = await respuesta.json();
    } catch (error) {
        throw new Error("El servidor devolvió una respuesta no válida.");
    }

    if (!respuesta.ok || resultado.error) {
        throw new Error(resultado.mensaje || "No se pudo completar la operación.");
    }

    return resultado;
}

async function cargarMedicos() {
    selectMedico.disabled = true;

    try {
        const respuesta = await fetch("medicos_api.php");
        const resultado = await leerRespuesta(respuesta);

        if (!Array.isArray(resultado.datos)) {
            throw new Error("La lista de médicos recibida no es válida.");
        }

        medicosDisponibles = resultado.datos;
        selectMedico.innerHTML = '<option value="">Selecciona un médico</option>';

        medicosDisponibles.forEach(medico => {
            const opcion = document.createElement("option");
            const nombre = `${medico.nombres} ${medico.apellidos}`.trim();
            const especialidad = String(medico.especialidad || "Sin especialidad");
            const colegiado = medico.colegiado
                ? ` · Colegiado ${medico.colegiado}`
                : "";

            opcion.value = String(medico.id_medico);
            opcion.textContent = `${nombre} — ${especialidad}${colegiado}`;
            selectMedico.appendChild(opcion);
        });

        if (medicosDisponibles.length === 0) {
            selectMedico.options[0].textContent = "No hay médicos registrados";
            mostrarHorarios();
            return;
        }

        selectMedico.disabled = false;
        mostrarHorarios();
    } catch (error) {
        console.error(error);
        selectMedico.replaceChildren(new Option(
            error.message || "No se pudieron cargar los médicos.",
            ""
        ));
        mostrarHorarios();
    }
}

async function cargarHorarios() {
    tabla.innerHTML = `
        <tr>
            <td colspan="8" class="text-center py-4">Cargando horarios...</td>
        </tr>`;

    try {
        const respuesta = await fetch("horarios_api.php");
        const resultado = await leerRespuesta(respuesta);

        if (!Array.isArray(resultado.datos)) {
            throw new Error("La lista de horarios recibida no es válida.");
        }

        horarios = resultado.datos.map(item => ({
            id: Number(item.id_horario),
            idMedico: Number(item.id_medico),
            dia: item.dia_semana,
            fechaAtencion: item.fecha_atencion || "",
            horaInicio: String(item.hora_inicio).slice(0, 5),
            horaFin: String(item.hora_fin).slice(0, 5)
        }));
        mostrarHorarios();
    } catch (error) {
        console.error(error);
        horarios = [];
        mostrarHorarios(error.message || "No se pudieron cargar los horarios.");
    }
}

function actualizarDiaPorFecha() {
    if (!inputFecha.value) {
        selectDia.disabled = false;
        return;
    }

    const [anio, mes, dia] = inputFecha.value.split("-").map(Number);
    const indiceDia = new Date(anio, mes - 1, dia).getDay();
    const dias = [
        "Domingo",
        "Lunes",
        "Martes",
        "Miércoles",
        "Jueves",
        "Viernes",
        "Sábado"
    ];

    selectDia.value = dias[indiceDia];
    selectDia.disabled = true;
}

function nuevoHorario() {
    horarioEditando = null;
    formulario.reset();
    validarFechaAtencion();
    actualizarDiaPorFecha();
    document.getElementById("tituloModalHorario").textContent =
        "Registrar horario médico";
}

formulario.addEventListener("submit", async function(evento) {
    evento.preventDefault();
    validarFechaAtencion();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const idMedico = Number(selectMedico.value);
    const dia = selectDia.value;
    const horaInicio = document.getElementById("horaInicio").value;
    const horaFin = document.getElementById("horaFin").value;
    const fechaAtencion = inputFecha.value || null;

    if (!Number.isInteger(idMedico) || idMedico <= 0) {
        alert("Selecciona un médico registrado.");
        return;
    }

    if (horaFin <= horaInicio) {
        alert("La hora de finalización debe ser posterior a la hora de inicio.");
        return;
    }

    const existeConflicto = horarios.some(h => {
        if (h.id === horarioEditando || h.idMedico !== idMedico || h.dia !== dia) {
            return false;
        }

        const fechasCompatibles =
            !fechaAtencion || !h.fechaAtencion || h.fechaAtencion === fechaAtencion;

        return fechasCompatibles
            && horaInicio < h.horaFin
            && horaFin > h.horaInicio;
    });

    if (existeConflicto) {
        alert("Este médico ya tiene un horario superpuesto para ese día y fecha.");
        return;
    }

    const botonGuardar = formulario.querySelector('button[type="submit"]');
    botonGuardar.disabled = true;

    try {
        const accion = horarioEditando ? "editar" : "crear";
        const respuesta = await fetch("horarios_api.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify({
                accion: accion,
                id_horario: horarioEditando,
                id_medico: idMedico,
                dia_semana: dia,
                fecha_atencion: fechaAtencion,
                hora_inicio: horaInicio,
                hora_fin: horaFin
            })
        });
        const resultado = await leerRespuesta(respuesta);
        await cargarHorarios();
        formulario.reset();
        actualizarDiaPorFecha();
        horarioEditando = null;
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalHorario")
        ).hide();
        mostrarMensajeHorario(
            resultado.mensaje || (
                accion === "editar"
                    ? "Horario actualizado correctamente."
                    : "Horario guardado correctamente."
            )
        );
    } catch (error) {
        alert(error.message || "No se pudo guardar el horario.");
    } finally {
        botonGuardar.disabled = false;
    }
});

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

function formatoFecha(fecha) {
    if (!fecha) return "Recurrente";

    const [anio, mes, dia] = fecha.split("-");
    return `${dia}/${mes}/${anio}`;
}

function calcularDuracion(inicio, fin) {
    const [h1, m1] = inicio.split(":").map(Number);
    const [h2, m2] = fin.split(":").map(Number);
    const minutos = (h2 * 60 + m2) - (h1 * 60 + m1);
    const horas = Math.floor(minutos / 60);
    const resto = minutos % 60;

    if (resto === 0) return horas + " h";
    if (horas === 0) return resto + " min";
    return horas + " h " + resto + " min";
}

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

function mostrarHorarios(errorCarga = "") {
    const texto = buscador.value.trim().toLowerCase();
    const diaSeleccionado = filtroDia.value;
    const resultados = horarios.filter(h => {
        const medico = medicosDisponibles.find(
            item => Number(item.id_medico) === h.idMedico
        );
        const datosMedico = medico
            ? `${medico.nombres} ${medico.apellidos} ${medico.especialidad} ${medico.colegiado || ""} ${h.idMedico}`
            : String(h.idMedico);
        const coincideMedico = !texto
            || datosMedico.toLowerCase().includes(texto)
            || formatoFecha(h.fechaAtencion).toLowerCase().includes(texto);
        const coincideDia = !diaSeleccionado || h.dia === diaSeleccionado;

        return coincideMedico && coincideDia;
    }).sort((a, b) => {
        const ordenDias = [
            "Lunes",
            "Martes",
            "Miércoles",
            "Jueves",
            "Viernes",
            "Sábado",
            "Domingo"
        ];
        const diferencia = ordenDias.indexOf(a.dia) - ordenDias.indexOf(b.dia);

        if (diferencia !== 0) return diferencia;
        if (a.fechaAtencion !== b.fechaAtencion) {
            return a.fechaAtencion.localeCompare(b.fechaAtencion);
        }

        return a.horaInicio.localeCompare(b.horaInicio);
    });

    document.getElementById("totalHorarios").textContent = horarios.length;
    document.getElementById("totalMedicos").textContent =
        new Set(horarios.map(h => h.idMedico)).size;

    const minutosTotales = horarios
        .filter(h => !h.fechaAtencion)
        .reduce((total, h) => {
            const [h1, m1] = h.horaInicio.split(":").map(Number);
            const [h2, m2] = h.horaFin.split(":").map(Number);
            return total + ((h2 * 60 + m2) - (h1 * 60 + m1));
        }, 0);

    document.getElementById("totalHoras").textContent =
        (minutosTotales / 60).toLocaleString("es-HN", {
            maximumFractionDigits: 1
        }) + " h";

    if (resultados.length === 0) {
        const mensaje = errorCarga || "No se encontraron horarios.";
        tabla.innerHTML = `
            <tr>
                <td colspan="8">
                    <div class="schedule-empty">
                        <i class="bi bi-calendar2-week"></i>
                        <p class="mt-2 mb-0">${escaparHTML(mensaje)}</p>
                    </div>
                </td>
            </tr>`;
        return;
    }

    tabla.innerHTML = resultados.map(h => {
        const acciones = puedeGestionarHorarios
            ? `<td>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary me-1"
                    onclick="editarHorario(${h.id})"
                    title="Editar">
                    <i class="bi bi-pencil"></i>
                </button>
                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="eliminarHorario(${h.id})"
                    title="Eliminar">
                    <i class="bi bi-trash"></i>
                </button>
            </td>`
            : '<td><span class="text-muted">Solo lectura</span></td>';

        return `
            <tr>
                <td><strong>#${h.id}</strong></td>
                <td>${escaparHTML(obtenerNombreMedico(h.idMedico))}</td>
                <td>${escaparHTML(formatoFecha(h.fechaAtencion))}</td>
                <td><span class="day-badge">${escaparHTML(h.dia)}</span></td>
                <td class="schedule-time">${formatoHora(h.horaInicio)}</td>
                <td class="schedule-time">${formatoHora(h.horaFin)}</td>
                <td>${calcularDuracion(h.horaInicio, h.horaFin)}</td>
                ${acciones}
            </tr>
        `;
    }).join("");
}

function obtenerNombreMedico(idMedico) {
    const medico = medicosDisponibles.find(
        item => Number(item.id_medico) === Number(idMedico)
    );

    if (!medico) return `Médico #${idMedico}`;
    return `${medico.nombres} ${medico.apellidos} — ${medico.especialidad}`;
}

function editarHorario(id) {
    const horario = horarios.find(h => h.id === Number(id));
    if (!horario) return;

    horarioEditando = horario.id;
    selectMedico.value = String(horario.idMedico);
    selectDia.value = horario.dia;
    inputFecha.value = horario.fechaAtencion;
    validarFechaAtencion();
    actualizarDiaPorFecha();
    document.getElementById("horaInicio").value = horario.horaInicio;
    document.getElementById("horaFin").value = horario.horaFin;
    document.getElementById("tituloModalHorario").textContent =
        "Editar horario #" + horario.id;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalHorario")
    ).show();
}

function eliminarHorario(id) {
    const horario = horarios.find(item => item.id === Number(id));
    if (!horario) return;

    horarioPendienteEliminar = horario.id;
    document.getElementById("referenciaHorarioEliminar").textContent =
        `Horario #${horario.id} — ${obtenerNombreMedico(horario.idMedico)}`;
    bootstrap.Modal.getOrCreateInstance(modalConfirmarEliminar).show();
}

async function confirmarEliminarHorario() {
    if (horarioPendienteEliminar === null) return;

    const id = horarioPendienteEliminar;
    botonConfirmarEliminar.disabled = true;
    try {
        const respuesta = await fetch("horarios_api.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify({
                accion: "eliminar",
                id_horario: id
            })
        });
        const resultado = await leerRespuesta(respuesta);
        horarioPendienteEliminar = null;
        bootstrap.Modal.getOrCreateInstance(modalConfirmarEliminar).hide();
        mostrarMensajeHorario(
            resultado.mensaje || "Horario eliminado correctamente.",
            true
        );
        await cargarHorarios();
    } catch (error) {
        mostrarMensajeHorario(
            error.message || "No se pudo eliminar el horario.",
            true
        );
    } finally {
        botonConfirmarEliminar.disabled = false;
    }
}

modalConfirmarEliminar.addEventListener("hidden.bs.modal", () => {
    horarioPendienteEliminar = null;
});

inputFecha.addEventListener("change", () => {
    validarFechaAtencion();
    actualizarDiaPorFecha();
});
buscador.addEventListener("input", () => mostrarHorarios());
filtroDia.addEventListener("change", () => mostrarHorarios());

validarFechaAtencion();
mostrarHorarios();
cargarMedicos();
cargarHorarios();

</script>

</body>
</html>
