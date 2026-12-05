
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Gestión de especialidades</title>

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
                <h5>Gestión de especialidades</h5>
                <p>Administra las áreas médicas de la clínica</p>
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
                    <h5>Directorio de especialidades</h5>
                    <p>Consulta y administra las especialidades médicas</p>
                </div>

                <button
                    type="button"
                    class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEspecialidad"
                    onclick="nuevaEspecialidad()">

                    <i class="bi bi-plus-lg"></i>
                    Nueva especialidad

                </button>

            </div>

            <div class="row g-3 mb-4">

                <div class="col-md-6">
                    <label for="buscarEspecialidad" class="form-label">
                        Buscar especialidad
                    </label>

                    <input
                        type="text"
                        id="buscarEspecialidad"
                        class="form-control"
                        placeholder="Buscar por nombre o descripción">
                </div>

                <div class="col-md-6">
                    <label for="filtroEstado" class="form-label">
                        Filtrar por estado
                    </label>

                    <select id="filtroEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Activa">Activas</option>
                        <option value="Inactiva">Inactivas</option>
                    </select>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table align-middle">

                    <thead>
                        <tr>
                            <th>ESPECIALIDAD</th>
                            <th>DESCRIPCIÓN</th>
                            <th>DURACIÓN</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaEspecialidades">

                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <i class="bi bi-clipboard2-pulse fs-1 text-secondary"></i>
                                <p class="mt-2 mb-0">
                                    Todavía no hay especialidades registradas.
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

<!-- Modal para registrar y editar especialidades -->

<div class="modal fade" id="modalEspecialidad" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="tituloModal">
                        Registrar especialidad
                    </h5>
                    <small class="text-muted">
                        Información de la especialidad médica
                    </small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <form id="formEspecialidad">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="nombre" class="form-label">
                                Nombre *
                            </label>

                            <input
                                type="text"
                                id="nombre"
                                class="form-control"
                                maxlength="100"
                                required
                                placeholder="Ej. Cardiología">

                        </div>

                        <div class="col-md-6">

                            <label for="duracion" class="form-label">
                                Duración de consulta (minutos) *
                            </label>

                            <input
                                type="number"
                                id="duracion"
                                class="form-control"
                                min="5"
                                max="240"
                                step="5"
                                value="30"
                                required>

                        </div>

                        <div class="col-12">

                            <label for="descripcion" class="form-label">
                                Descripción
                            </label>

                            <textarea
                                id="descripcion"
                                class="form-control"
                                rows="3"
                                maxlength="500"
                                placeholder="Describe el área médica y sus servicios"></textarea>

                        </div>

                        <div class="col-md-6">

                            <label for="estado" class="form-label">
                                Estado *
                            </label>

                            <select id="estado" class="form-select" required>
                                <option value="Activa">Activa</option>
                                <option value="Inactiva">Inactiva</option>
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
                        Guardar especialidad
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

let especialidades = [];
let especialidadEditando = null;

const formulario = document.getElementById("formEspecialidad");
const tabla = document.getElementById("tablaEspecialidades");
const buscador = document.getElementById("buscarEspecialidad");
const filtro = document.getElementById("filtroEstado");

function nuevaEspecialidad() {

    especialidadEditando = null;

    formulario.reset();

    document.getElementById("tituloModal").textContent =
        "Registrar especialidad";

    document.getElementById("duracion").value = 30;
    document.getElementById("estado").value = "Activa";

}

formulario.addEventListener("submit", function(evento) {

    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const nombre = document.getElementById("nombre").value.trim();

    const duplicada = especialidades.some(e =>
        e.nombre.toLowerCase() === nombre.toLowerCase() &&
        e.id !== especialidadEditando
    );

    if (duplicada) {
        alert("Esta especialidad ya está registrada.");
        return;
    }

    const especialidad = {

        id: especialidadEditando || Date.now(),

        nombre: nombre,

        descripcion: document.getElementById("descripcion").value.trim(),

        duracion: Number(document.getElementById("duracion").value),

        estado: document.getElementById("estado").value

    };

    if (especialidadEditando) {

        especialidades = especialidades.map(e =>
            e.id === especialidadEditando ? especialidad : e
        );

    } else {

        especialidades.push(especialidad);

    }

    formulario.reset();

    especialidadEditando = null;

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalEspecialidad")
    ).hide();

    mostrarEspecialidades();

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

function mostrarEspecialidades() {

    const texto = buscador.value.trim().toLowerCase();

    const estado = filtro.value;

    const resultados = especialidades.filter(e => {

        return (

            (
                e.nombre.toLowerCase().includes(texto) ||
                e.descripcion.toLowerCase().includes(texto)
            ) &&

            (!estado || e.estado === estado)

        );

    });

    if (resultados.length === 0) {

        tabla.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-5">
                    <i class="bi bi-clipboard2-pulse fs-1 text-secondary"></i>
                    <p class="mt-2 mb-0">
                        No se encontraron especialidades.
                    </p>
                </td>
            </tr>
        `;

        return;

    }

    tabla.innerHTML = resultados.map(e => `

        <tr>

            <td>
                <strong>${escaparHTML(e.nombre)}</strong>
            </td>

            <td>
                ${escaparHTML(e.descripcion || "Sin descripción")}
            </td>

            <td>
                ${e.duracion} minutos
            </td>

            <td>
                <span class="badge ${e.estado === "Activa" ? "bg-success" : "bg-secondary"}">
                    ${escaparHTML(e.estado)}
                </span>
            </td>

            <td>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-primary me-1"
                    onclick="editarEspecialidad(${e.id})"
                    title="Editar">

                    <i class="bi bi-pencil"></i>

                </button>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="eliminarEspecialidad(${e.id})"
                    title="Eliminar">

                    <i class="bi bi-trash"></i>

                </button>

            </td>

        </tr>

    `).join("");

}

function editarEspecialidad(id) {

    const especialidad = especialidades.find(e => e.id === id);

    if (!especialidad) return;

    especialidadEditando = id;

    document.getElementById("nombre").value = especialidad.nombre;

    document.getElementById("descripcion").value = especialidad.descripcion;

    document.getElementById("duracion").value = especialidad.duracion;

    document.getElementById("estado").value = especialidad.estado;

    document.getElementById("tituloModal").textContent =
        "Editar especialidad";

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalEspecialidad")
    ).show();

}

function eliminarEspecialidad(id) {

    if (!confirm("¿Deseas eliminar esta especialidad?")) return;

    especialidades = especialidades.filter(e => e.id !== id);

    mostrarEspecialidades();

}

buscador.addEventListener("input", mostrarEspecialidades);

filtro.addEventListener("change", mostrarEspecialidades);

</script>

</body>
</html>
