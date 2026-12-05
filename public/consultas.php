
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Gestión de consultas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>

<div class="app-container">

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

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Gestión de consultas</h5>
                <p>Registra y administra la información clínica de los pacientes</p>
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
                    <h5>Historial de consultas</h5>
                    <p>Consulta los diagnósticos y tratamientos registrados</p>
                </div>

                <button
                    type="button"
                    class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalConsulta"
                    onclick="nuevaConsulta()">

                    <i class="bi bi-plus-lg"></i>
                    Nueva consulta

                </button>

            </div>

            <!-- BUSCADOR Y FILTRO -->

            <div class="row g-3 mb-4">

                <div class="col-md-7">

                    <label for="buscarConsulta" class="form-label">
                        Buscar consulta
                    </label>

                    <input
                        type="text"
                        id="buscarConsulta"
                        class="form-control"
                        placeholder="Buscar por ID de cita, motivo o diagnóstico">

                </div>

                <div class="col-md-5">

                    <label for="filtroFecha" class="form-label">
                        Filtrar por fecha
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
                            <th>ID CITA</th>
                            <th>FECHA</th>
                            <th>MOTIVO</th>
                            <th>DIAGNÓSTICO</th>
                            <th>TRATAMIENTO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaConsultas">

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-clipboard2-heart fs-1 text-secondary"></i>
                                <p class="mt-2 mb-0">
                                    Todavía no hay consultas registradas.
                                </p>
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

<!-- MODAL REGISTRAR / EDITAR CONSULTA -->

<div class="modal fade" id="modalConsulta" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="tituloModalConsulta">
                        Registrar consulta
                    </h5>

                    <small class="text-muted">
                        Información clínica del paciente
                    </small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <form id="formConsulta">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="idCita" class="form-label">
                                ID de la cita *
                            </label>

                            <input
                                type="number"
                                id="idCita"
                                class="form-control"
                                min="1"
                                required
                                placeholder="Ingrese el ID de la cita">

                        </div>

                        <div class="col-md-6">

                            <label for="fechaConsulta" class="form-label">
                                Fecha de consulta *
                            </label>

                            <input
                                type="date"
                                id="fechaConsulta"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-12">

                            <label for="motivo" class="form-label">
                                Motivo de consulta
                            </label>

                            <textarea
                                id="motivo"
                                class="form-control"
                                rows="2"
                                placeholder="Describa el motivo de la consulta"></textarea>

                        </div>

                        <div class="col-12">

                            <label for="diagnostico" class="form-label">
                                Diagnóstico
                            </label>

                            <textarea
                                id="diagnostico"
                                class="form-control"
                                rows="3"
                                placeholder="Ingrese el diagnóstico médico"></textarea>

                        </div>

                        <div class="col-12">

                            <label for="tratamiento" class="form-label">
                                Tratamiento
                            </label>

                            <textarea
                                id="tratamiento"
                                class="form-control"
                                rows="3"
                                placeholder="Describa el tratamiento indicado"></textarea>

                        </div>

                        <div class="col-12">

                            <label for="observaciones" class="form-label">
                                Observaciones adicionales
                            </label>

                            <textarea
                                id="observaciones"
                                class="form-control"
                                rows="2"
                                placeholder="Observaciones adicionales del médico"></textarea>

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
                        Guardar consulta
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let consultas = [];
let consultaEditando = null;

const formulario = document.getElementById("formConsulta");
const tabla = document.getElementById("tablaConsultas");
const buscador = document.getElementById("buscarConsulta");
const filtroFecha = document.getElementById("filtroFecha");

function nuevaConsulta() {

    consultaEditando = null;

    formulario.reset();

    document.getElementById("tituloModalConsulta").textContent =
        "Registrar consulta";

    document.getElementById("fechaConsulta").value =
        new Date().toISOString().split("T")[0];

}

formulario.addEventListener("submit", function(evento) {

    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const fecha = document.getElementById("fechaConsulta").value;

    const hoy = new Date().toISOString().split("T")[0];

    if (fecha > hoy) {
        alert("La fecha de consulta no puede ser futura.");
        return;
    }

    const idCita = Number(document.getElementById("idCita").value);

    const citaDuplicada = consultas.some(c =>
        c.idCita === idCita &&
        c.id !== consultaEditando
    );

    if (citaDuplicada) {
        alert("Esta cita ya tiene una consulta registrada.");
        return;
    }

    const consulta = {

        id: consultaEditando || Date.now(),

        idCita: idCita,

        fecha: fecha,

        motivo: document.getElementById("motivo").value.trim(),

        diagnostico: document.getElementById("diagnostico").value.trim(),

        tratamiento: document.getElementById("tratamiento").value.trim(),

        observaciones: document.getElementById("observaciones").value.trim()

    };

    if (consultaEditando) {

        consultas = consultas.map(c =>
            c.id === consultaEditando ? consulta : c
        );

    } else {

        consultas.push(consulta);

    }

    formulario.reset();

    consultaEditando = null;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalConsulta")
    ).hide();

    mostrarConsultas();

});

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

function mostrarConsultas() {

    const texto = buscador.value.trim().toLowerCase();
    const fecha = filtroFecha.value;

    const resultados = consultas.filter(c => {

        const coincideTexto =
            c.motivo.toLowerCase().includes(texto) ||
            c.diagnostico.toLowerCase().includes(texto) ||
            String(c.idCita).includes(texto);

        const coincideFecha = !fecha || c.fecha === fecha;

        return coincideTexto && coincideFecha;

    });

    if (resultados.length === 0) {

        tabla.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="bi bi-clipboard2-heart fs-1 text-secondary"></i>
                    <p class="mt-2 mb-0">
                        No se encontraron consultas.
                    </p>
                </td>
            </tr>
        `;

        return;

    }

    tabla.innerHTML = resultados.map(c => `

        <tr>

            <td>#${c.idCita}</td>

            <td>${escaparHTML(c.fecha)}</td>

            <td>${escaparHTML(c.motivo || "No especificado")}</td>

            <td>${escaparHTML(c.diagnostico || "Pendiente")}</td>

            <td>${escaparHTML(c.tratamiento || "No especificado")}</td>

            <td>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary me-1"
                    onclick="editarConsulta(${c.id})"
                    title="Editar">

                    <i class="bi bi-pencil"></i>

                </button>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="eliminarConsulta(${c.id})"
                    title="Eliminar">

                    <i class="bi bi-trash"></i>

                </button>

            </td>

        </tr>

    `).join("");

}

function editarConsulta(id) {

    const consulta = consultas.find(c => c.id === id);

    if (!consulta) return;

    consultaEditando = id;

    document.getElementById("idCita").value = consulta.idCita;

    document.getElementById("fechaConsulta").value = consulta.fecha;

    document.getElementById("motivo").value = consulta.motivo;

    document.getElementById("diagnostico").value = consulta.diagnostico;

    document.getElementById("tratamiento").value = consulta.tratamiento;

    document.getElementById("observaciones").value = consulta.observaciones;

    document.getElementById("tituloModalConsulta").textContent =
        "Editar consulta";

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalConsulta")
    ).show();

}

function eliminarConsulta(id) {

    if (!confirm("¿Deseas eliminar este registro de consulta?")) return;

    consultas = consultas.filter(c => c.id !== id);

    mostrarConsultas();

}

buscador.addEventListener("input", mostrarConsultas);

filtroFecha.addEventListener("change", mostrarConsultas);

mostrarConsultas();

</script>

</body>
</html>
