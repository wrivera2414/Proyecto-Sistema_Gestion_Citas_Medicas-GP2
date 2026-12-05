
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Gestión de médicos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/estilos.css">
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
            <i class="bi bi-three-dots"></i>
        </div>

    </aside>

    <!-- CONTENIDO PRINCIPAL -->

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Gestión de médicos</h5>
                <p>Administra el personal médico de la clínica</p>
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
                    <h5>Directorio de médicos</h5>
                    <p>Consulta y administra la información de los médicos</p>
                </div>

                <div class="d-flex flex-wrap gap-2">

                    <a href="horarios.php" class="btn btn-outline-primary">
                        <i class="bi bi-clock-history"></i>
                        Gestionar horarios
                    </a>

                    <button
                        type="button"
                        class="btn-primary-custom"
                        data-bs-toggle="modal"
                        data-bs-target="#modalMedico"
                        onclick="nuevoMedico()">

                        <i class="bi bi-plus-lg"></i>
                        Nuevo médico

                    </button>

                </div>

            </div>

            <!-- BÚSQUEDA Y FILTROS -->

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label for="buscarMedico" class="form-label">
                        Buscar médico
                    </label>

                    <input
                        type="text"
                        id="buscarMedico"
                        class="form-control"
                        placeholder="Buscar por nombre o colegiado">
                </div>

                <div class="col-md-6">
                    <label for="filtroEspecialidad" class="form-label">
                        Filtrar por especialidad
                    </label>

                    <select id="filtroEspecialidad" class="form-select">
                        <option value="">Todas las especialidades</option>
                        <option value="Cardiología">Cardiología</option>
                        <option value="Pediatría">Pediatría</option>
                        <option value="Medicina general">Medicina general</option>
                        <option value="Dermatología">Dermatología</option>
                        <option value="Ginecología">Ginecología</option>
                    </select>
                </div>

            </div>

            <!-- TABLA DE MÉDICOS -->

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>MÉDICO</th>
                            <th>COLEGIADO</th>
                            <th>ESPECIALIDAD</th>
                            <th>TELÉFONO</th>
                            <th>CORREO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaMedicos">

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-person-badge fs-1 text-secondary"></i>
                                <p class="mt-2 mb-0">
                                    Todavía no hay médicos cargados.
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

<!-- MODAL PARA REGISTRAR Y EDITAR MÉDICOS -->

<div class="modal fade" id="modalMedico" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="tituloModal">Registrar médico</h5>
                    <small class="text-muted">Información del profesional</small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <form id="formMedico">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nombres" class="form-label">Nombres *</label>
                            <input
                                type="text"
                                id="nombres"
                                class="form-control"
                                maxlength="100"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">Apellidos *</label>
                            <input
                                type="text"
                                id="apellidos"
                                class="form-control"
                                maxlength="100"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="colegiado" class="form-label">
                                Número de colegiado
                            </label>
                            <input
                                type="text"
                                id="colegiado"
                                class="form-control"
                                maxlength="50">
                        </div>

                        <div class="col-md-6">
                            <label for="especialidad" class="form-label">
                                Especialidad *
                            </label>

                            <select id="especialidad" class="form-select" required>
                                <option value="">Seleccione una especialidad</option>
                                <option value="Cardiología">Cardiología</option>
                                <option value="Pediatría">Pediatría</option>
                                <option value="Medicina general">Medicina general</option>
                                <option value="Dermatología">Dermatología</option>
                                <option value="Ginecología">Ginecología</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input
                                type="tel"
                                id="telefono"
                                class="form-control"
                                maxlength="20">
                        </div>

                        <div class="col-md-6">
                            <label for="correo" class="form-label">
                                Correo electrónico
                            </label>
                            <input
                                type="email"
                                id="correo"
                                class="form-control"
                                maxlength="100">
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
                        Guardar médico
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

let medicos = [];

let medicoEditando = null;

const formulario = document.getElementById("formMedico");

const tabla = document.getElementById("tablaMedicos");

const buscador = document.getElementById("buscarMedico");

const filtro = document.getElementById("filtroEspecialidad");


// ==========================================
// NUEVO MÉDICO
// ==========================================

function nuevoMedico() {

    medicoEditando = null;

    formulario.reset();

    document.getElementById("tituloModal").textContent =
        "Registrar médico";

}


// ==========================================
// GUARDAR MÉDICO
// ==========================================

formulario.addEventListener("submit", function(evento) {

    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const colegiado = document.getElementById("colegiado").value.trim();

    // Validar colegiado duplicado

    if (colegiado && medicos.some(m =>
        m.colegiado.toLowerCase() === colegiado.toLowerCase() &&
        m.id !== medicoEditando
    )) {

        alert("Este número de colegiado ya está registrado.");

        return;

    }

    const medico = {

        id: medicoEditando || Date.now(),

        nombres: document.getElementById("nombres").value.trim(),

        apellidos: document.getElementById("apellidos").value.trim(),

        colegiado: colegiado,

        especialidad: document.getElementById("especialidad").value,

        telefono: document.getElementById("telefono").value.trim(),

        correo: document.getElementById("correo").value.trim()

    };

    if (medicoEditando) {

        medicos = medicos.map(m =>
            m.id === medicoEditando ? medico : m
        );

    } else {

        medicos.push(medico);

    }

    formulario.reset();

    medicoEditando = null;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalMedico")
    ).hide();

    mostrarMedicos();

});


// ==========================================
// ESCAPAR TEXTO HTML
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
// MOSTRAR MÉDICOS
// ==========================================

function mostrarMedicos() {

    const texto = buscador.value.trim().toLowerCase();

    const especialidad = filtro.value;

    const resultados = medicos.filter(m => {

        const nombre = (
            m.nombres + " " + m.apellidos
        ).toLowerCase();

        return (

            (
                nombre.includes(texto) ||
                m.colegiado.toLowerCase().includes(texto)
            ) &&

            (!especialidad || m.especialidad === especialidad)

        );

    });

    if (resultados.length === 0) {

        tabla.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5">
                    <i class="bi bi-person-badge fs-1 text-secondary"></i>
                    <p class="mt-2 mb-0">No se encontraron médicos.</p>
                </td>
            </tr>
        `;

        return;

    }

    tabla.innerHTML = resultados.map(m => `

        <tr>

            <td>
                <strong>
                    ${escaparHTML(m.nombres)}
                    ${escaparHTML(m.apellidos)}
                </strong>
            </td>

            <td>
                ${escaparHTML(m.colegiado || "No registrado")}
            </td>

            <td>
                ${escaparHTML(m.especialidad)}
            </td>

            <td>
                ${escaparHTML(m.telefono || "No registrado")}
            </td>

            <td>
                ${escaparHTML(m.correo || "No registrado")}
            </td>

            <td>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary me-1"
                    onclick="editarMedico(${m.id})"
                    title="Editar médico">

                    <i class="bi bi-pencil"></i>

                </button>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="eliminarMedico(${m.id})"
                    title="Eliminar médico">

                    <i class="bi bi-trash"></i>

                </button>

            </td>

        </tr>

    `).join("");

}


// ==========================================
// EDITAR MÉDICO
// ==========================================

function editarMedico(id) {

    const medico = medicos.find(m => m.id === id);

    if (!medico) return;

    medicoEditando = id;

    document.getElementById("nombres").value =
        medico.nombres;

    document.getElementById("apellidos").value =
        medico.apellidos;

    document.getElementById("colegiado").value =
        medico.colegiado;

    document.getElementById("especialidad").value =
        medico.especialidad;

    document.getElementById("telefono").value =
        medico.telefono;

    document.getElementById("correo").value =
        medico.correo;

    document.getElementById("tituloModal").textContent =
        "Editar médico";

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalMedico")
    ).show();

}


// ==========================================
// ELIMINAR MÉDICO
// ==========================================

function eliminarMedico(id) {

    if (!confirm("¿Deseas eliminar este médico?")) {
        return;
    }

    medicos = medicos.filter(m => m.id !== id);

    mostrarMedicos();

}


// ==========================================
// EVENTOS DE BÚSQUEDA Y FILTRO
// ==========================================

buscador.addEventListener("input", mostrarMedicos);

filtro.addEventListener("change", mostrarMedicos);

</script>

</body>
</html>
