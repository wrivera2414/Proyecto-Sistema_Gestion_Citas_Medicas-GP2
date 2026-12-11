<?php
require_once dirname(__DIR__) . '/views/sesion.php';
exigirAdministrador();
require_once dirname(__DIR__) . '/controllers/EspecialidadController.php';

$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <title>MediCitas | Gestión de especialidades</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<script src="js/tema.js?v=20261207-electric"></script>
<link rel="stylesheet" href="css/estilos.css?v=20261207-electric">
</head>


<body>

<div class="app-container">

 <?php require dirname(__DIR__) . '/views/sidebar.php'; ?>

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

                <?php require dirname(__DIR__) . '/views/menu_usuario.php'; ?>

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

            <div class="table-responsive specialty-table-shell">

                <table class="table align-middle specialty-table" aria-label="Directorio de especialidades">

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
                            <td colspan="5" class="specialty-empty-cell">
                                <div class="specialty-empty-icon">
                                    <i class="bi bi-clipboard2-pulse"></i>
                                </div>
                                <strong>Sin especialidades registradas</strong>
                                <span>Agrega una especialidad para comenzar el directorio.</span>
                            </td>
                        </tr>

                    </tbody>

                </table>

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
                                max="480"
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
const API = "especialidades_api.php";
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";

// Escapar texto antes de mostrarlo en la tabla
function escaparHTML(valor) {
    return String(valor ?? "").replace(/[&<>"']/g, caracter => ({
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
    })[caracter]);
}

// Consultar la base de datos
async function cargarEspecialidades() {
    try {
        const parametros = new URLSearchParams({
            buscar: buscador.value.trim(),
            estado: filtro.value
        });

        const respuesta = await fetch(`${API}?${parametros}`);
        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            throw new Error(resultado.mensaje || "No se pudieron cargar las especialidades.");
        }

        especialidades = resultado.datos || [];
        mostrarEspecialidades();

    } catch (error) {
        console.error(error);
        tabla.innerHTML = `
            <tr>
                <td colspan="5" class="text-center py-5 text-danger">
                    ${escaparHTML(error.message)}
                </td>
            </tr>`;
    }
}

// Abrir modal para registrar
function nuevaEspecialidad() {
    especialidadEditando = null;
    formulario.reset();

    document.getElementById("tituloModal").textContent =
        "Registrar especialidad";

    document.getElementById("duracion").value = 30;
    document.getElementById("estado").value = "Activa";
}

// Guardar o actualizar
formulario.addEventListener("submit", async function(evento) {
    evento.preventDefault();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const datos = {
        accion: especialidadEditando ? "editar" : "crear",
        nombre: document.getElementById("nombre").value.trim(),
        descripcion: document.getElementById("descripcion").value.trim(),
        duracion: document.getElementById("duracion").value,
        estado: document.getElementById("estado").value
    };

    if (especialidadEditando) {
        datos.id = especialidadEditando;
    }

    try {
        const respuesta = await fetch(API, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify(datos)
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            throw new Error(resultado.mensaje || "No se pudo guardar.");
        }

        mostrarNotificacion(resultado.mensaje, 'success');

        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalEspecialidad")
        ).hide();

        formulario.reset();
        especialidadEditando = null;

        await cargarEspecialidades();

    } catch (error) {
        alert(error.message);
        console.error(error);
    }
});

// Mostrar registros en la tabla
function mostrarEspecialidades() {
    if (especialidades.length === 0) {
        tabla.innerHTML = `
            <tr>
                <td colspan="5" class="specialty-empty-cell">
                    <div class="specialty-empty-icon">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>
                    <strong>Sin especialidades registradas</strong>
                    <span>Agrega una especialidad para comenzar el directorio.</span>
                </td>
            </tr>`;
        return;
    }

    tabla.innerHTML = especialidades.map(e => `
        <tr>
            <td>
                <div class="specialty-name">
                    <span class="specialty-icon"><i class="bi bi-clipboard2-pulse"></i></span>
                    <strong>${escaparHTML(e.nombre)}</strong>
                </div>
            </td>
            <td>
                <span class="specialty-description" title="${escaparHTML(e.descripcion || "Sin descripción")}">
                    ${escaparHTML(e.descripcion || "Sin descripción")}
                </span>
            </td>
            <td>
                <span class="specialty-duration">
                    <i class="bi bi-clock"></i>
                    ${escaparHTML(e.duracion)} min
                </span>
            </td>
            <td>
                <span class="specialty-status ${e.estado === "Activa" ? "is-active" : "is-inactive"}">
                    <span class="specialty-status-dot"></span>
                    ${escaparHTML(e.estado)}
                </span>
            </td>
            <td>
                <div class="specialty-actions">
                    <button
                        type="button"
                        class="btn btn-sm btn-outline-primary specialty-action"
                        onclick="editarEspecialidad(${Number(e.id_especialidad)})"
                        title="Editar"
                        aria-label="Editar ${escaparHTML(e.nombre)}">
                        <i class="bi bi-pencil"></i>
                    </button>

                    <button
                        type="button"
                        class="btn btn-sm ${e.estado === "Activa" ? "btn-outline-success" : "btn-outline-danger"} specialty-action"
                        onclick="cambiarEstado(${Number(e.id_especialidad)}, '${e.estado === "Activa" ? "Inactiva" : "Activa"}')"
                        title="${e.estado === "Activa" ? "Desactivar" : "Activar"}"
                        aria-label="${e.estado === "Activa" ? "Desactivar" : "Activar"} ${escaparHTML(e.nombre)}">
                        <i class="bi ${e.estado === "Activa" ? "bi-toggle-off" : "bi-toggle-on"}"></i>
                    </button>
                </div>
            </td>
        </tr>
    `).join("");
}

// Abrir modal para editar
function editarEspecialidad(id) {
    const especialidad = especialidades.find(
        e => Number(e.id_especialidad) === Number(id)
    );

    if (!especialidad) return;

    especialidadEditando = Number(id);

    document.getElementById("nombre").value = especialidad.nombre;
    document.getElementById("descripcion").value = especialidad.descripcion || "";
    document.getElementById("duracion").value = especialidad.duracion;
    document.getElementById("estado").value = especialidad.estado;

    document.getElementById("tituloModal").textContent =
        "Editar especialidad";

    bootstrap.Modal.getOrCreateInstance(
        document.getElementById("modalEspecialidad")
    ).show();
}

// Activar o desactivar
async function cambiarEstado(id, estado) {
    try {
        const respuesta = await fetch(API, {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify({
                accion: "estado",
                id: id,
                estado: estado
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            throw new Error(resultado.mensaje || "No se pudo cambiar el estado.");
        }

        mostrarNotificacion(resultado.mensaje, 'success');
        await cargarEspecialidades();

   } catch (error) {
    mostrarNotificacion(error.message, 'error');
    console.error(error);
    }
}

// Buscar y filtrar
buscador.addEventListener("input", cargarEspecialidades);
filtro.addEventListener("change", cargarEspecialidades);

// Cargar datos al abrir la página
document.addEventListener("DOMContentLoaded", cargarEspecialidades);


function mostrarNotificacion(mensaje, tipo = 'success') {
    const toastElemento = document.getElementById('notificacionToast');
    const mensajeElemento = document.getElementById('mensajeToast');

    mensajeElemento.textContent = mensaje;

    toastElemento.classList.remove(
        'text-bg-success',
        'text-bg-danger',
        'text-bg-warning'
    );

    toastElemento.classList.add(
        tipo === 'success' ? 'text-bg-success' :
        tipo === 'error' ? 'text-bg-danger' :
        'text-bg-warning'
    );

    const toast = bootstrap.Toast.getOrCreateInstance(toastElemento, {
        delay: 3000
    });

    toast.show();
}

</script>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="notificacionToast"
         class="toast align-items-center text-bg-success border-0"
         role="alert"
         aria-live="assertive"
         aria-atomic="true">

        <div class="d-flex">
            <div class="toast-body" id="mensajeToast">
                Operación realizada correctamente.
            </div>

            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">
            </button>
        </div>
    </div>
</div>


</body>
</html>
