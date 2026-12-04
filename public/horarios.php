
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Horarios médicos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">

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

            <a href="horarios.php"
               class="menu-link <?= $paginaActual === 'horarios.php' ? 'active' : '' ?>">
                <i class="bi bi-clock-history"></i>
                <span>Horarios médicos</span>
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
        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Horarios médicos</h5>
                <p>Administra los días y las horas de atención de los médicos</p>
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
                    <h5>Agenda de disponibilidad</h5>
                    <p>Define los horarios de atención por médico y día de la semana</p>
                </div>

                <button
                    type="button"
                    class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalHorario"
                    onclick="nuevoHorario()">

                    <i class="bi bi-plus-lg"></i>
                    Nuevo horario

                </button>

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
                        placeholder="Ingrese el ID del médico">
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
                            <th>DÍA</th>
                            <th>HORA DE INICIO</th>
                            <th>HORA DE FINALIZACIÓN</th>
                            <th>DURACIÓN</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaHorarios">

                        <tr>
                            <td colspan="7">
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
                Los horarios permiten definir la disponibilidad semanal de cada médico.
                Los registros de esta versión son temporales.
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
                                ID del médico *
                            </label>

                            <input
                                type="number"
                                id="idMedico"
                                class="form-control"
                                min="1"
                                required
                                placeholder="Ingrese el ID del médico">

                            <small class="text-muted">
                                Utiliza el identificador del médico registrado.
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
                        No se permiten horarios superpuestos para el mismo médico y día.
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

// ==========================================
// DATOS TEMPORALES
// ==========================================

let horarios = [];

let horarioEditando = null;

const formulario = document.getElementById("formHorario");

const tabla = document.getElementById("tablaHorarios");

const buscador = document.getElementById("buscarHorario");

const filtroDia = document.getElementById("filtroDia");

// ==========================================
// NUEVO HORARIO
// ==========================================

function nuevoHorario() {

    horarioEditando = null;

    formulario.reset();

    document.getElementById("tituloModalHorario").textContent =
        "Registrar horario médico";

}

// ==========================================
// GENERAR ID
// ==========================================

function siguienteId() {

    if (horarios.length === 0) return 1;

    return Math.max(...horarios.map(h => h.id)) + 1;

}

// ==========================================
// GUARDAR HORARIO
// ==========================================

formulario.addEventListener("submit", function(evento) {

    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const idMedico = Number(
        document.getElementById("idMedico").value
    );

    const dia = document.getElementById("diaSemana").value;

    const horaInicio = document.getElementById("horaInicio").value;

    const horaFin = document.getElementById("horaFin").value;

    if (horaFin <= horaInicio) {

        alert("La hora de finalización debe ser posterior a la hora de inicio.");

        return;

    }

    // Validar que no existan horarios superpuestos
    // para el mismo médico y día.

    const existeConflicto = horarios.some(h => {

        if (h.id === horarioEditando) return false;

        if (h.idMedico !== idMedico || h.dia !== dia) {
            return false;
        }

        return horaInicio < h.horaFin && horaFin > h.horaInicio;

    });

    if (existeConflicto) {

        alert(
            "Este médico ya tiene un horario registrado que se superpone con ese intervalo."
        );

        return;

    }

    const horario = {

        id: horarioEditando || siguienteId(),

        idMedico: idMedico,

        dia: dia,

        horaInicio: horaInicio,

        horaFin: horaFin

    };

    if (horarioEditando) {

        horarios = horarios.map(h =>
            h.id === horarioEditando ? horario : h
        );

    } else {

        horarios.push(horario);

    }

    formulario.reset();

    horarioEditando = null;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalHorario")
    ).hide();

    mostrarHorarios();

});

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
// DURACIÓN DEL HORARIO
// ==========================================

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
// MOSTRAR HORARIOS
// ==========================================

function mostrarHorarios() {

    const texto = buscador.value.trim();

    const diaSeleccionado = filtroDia.value;

    const resultados = horarios.filter(h => {

        const coincideMedico =
            !texto || String(h.idMedico).includes(texto);

        const coincideDia =
            !diaSeleccionado || h.dia === diaSeleccionado;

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

        const diferencia =
            ordenDias.indexOf(a.dia) - ordenDias.indexOf(b.dia);

        if (diferencia !== 0) return diferencia;

        return a.horaInicio.localeCompare(b.horaInicio);

    });

    // Indicadores

    document.getElementById("totalHorarios").textContent =
        horarios.length;

    const medicosUnicos = new Set(
        horarios.map(h => h.idMedico)
    );

    document.getElementById("totalMedicos").textContent =
        medicosUnicos.size;

    const minutosTotales = horarios.reduce((total, h) => {

        const [h1, m1] = h.horaInicio.split(":").map(Number);

        const [h2, m2] = h.horaFin.split(":").map(Number);

        return total + ((h2 * 60 + m2) - (h1 * 60 + m1));

    }, 0);

    document.getElementById("totalHoras").textContent =
        (minutosTotales / 60).toLocaleString("es-HN", {
            maximumFractionDigits: 1
        }) + " h";

    // Tabla

    if (resultados.length === 0) {

        tabla.innerHTML = `
            <tr>
                <td colspan="7">
                    <div class="schedule-empty">
                        <i class="bi bi-calendar2-week"></i>
                        <p class="mt-2 mb-0">
                            No se encontraron horarios.
                        </p>
                    </div>
                </td>
            </tr>
        `;

        return;

    }

    tabla.innerHTML = resultados.map(h => `

        <tr>

            <td>
                <strong>#${h.id}</strong>
            </td>

            <td>
                Médico #${h.idMedico}
            </td>

            <td>
                <span class="day-badge">
                    ${escaparHTML(h.dia)}
                </span>
            </td>

            <td class="schedule-time">
                ${formatoHora(h.horaInicio)}
            </td>

            <td class="schedule-time">
                ${formatoHora(h.horaFin)}
            </td>

            <td>
                ${calcularDuracion(h.horaInicio, h.horaFin)}
            </td>

            <td>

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

            </td>

        </tr>

    `).join("");

}

// ==========================================
// EDITAR HORARIO
// ==========================================

function editarHorario(id) {

    const horario = horarios.find(h => h.id === id);

    if (!horario) return;

    horarioEditando = id;

    document.getElementById("idMedico").value =
        horario.idMedico;

    document.getElementById("diaSemana").value =
        horario.dia;

    document.getElementById("horaInicio").value =
        horario.horaInicio;

    document.getElementById("horaFin").value =
        horario.horaFin;

    document.getElementById("tituloModalHorario").textContent =
        "Editar horario #" + horario.id;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalHorario")
    ).show();

}

// ==========================================
// ELIMINAR HORARIO
// ==========================================

function eliminarHorario(id) {

    if (!confirm("¿Deseas eliminar este horario médico?")) {
        return;
    }

    horarios = horarios.filter(h => h.id !== id);

    mostrarHorarios();

}

// ==========================================
// EVENTOS
// ==========================================

buscador.addEventListener("input", mostrarHorarios);

filtroDia.addEventListener("change", mostrarHorarios);

// ==========================================
// INICIALIZAR
// ==========================================

mostrarHorarios();

</script>

</body>
</html>
