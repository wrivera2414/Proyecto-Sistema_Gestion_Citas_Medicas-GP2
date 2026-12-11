
<?php
require_once dirname(__DIR__) . '/views/sesion.php';
exigirAdministrador();
$paginaActual = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <title>MediCitas | Gestión de médicos</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261210-font-size">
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

    <main class="main-content directory-view">

        <header class="topbar">

            <div>
                <h5>Gestión de médicos</h5>
                <p>Administra el personal médico de la clínica</p>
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
                    </select>
                </div>

            </div>

            <!-- TABLA DE MÉDICOS -->

            <div class="table-responsive">

                <table class="table medicos-table align-middle">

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
                Los médicos se consultan y guardan en la base de datos.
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
                                minlength="3"
                                maxlength="100"
                                required>
                        </div>

                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">Apellidos *</label>
                            <input
                                type="text"
                                id="apellidos"
                                class="form-control"
                                minlength="3"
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
                                inputmode="numeric"
                                pattern="[0-9]{1,5}"
                                maxlength="5"
                                autocomplete="off">
                        </div>

                        <div class="col-md-6">
                            <label for="especialidad" class="form-label">
                                Especialidad *
                            </label>

                            <select id="especialidad" class="form-select" required>
                                <option value="">Seleccione una especialidad</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input
                                type="tel"
                                id="telefono"
                                class="form-control"
                                placeholder="0000-0000"
                                inputmode="numeric"
                                pattern="[0-9]{4}-[0-9]{4}"
                                maxlength="9"
                                autocomplete="tel">
                        </div>

                        <div class="col-md-6">
                            <label for="correo" class="form-label">
                                Correo electrónico
                            </label>
                            <input
                                type="email"
                                id="correo"
                                class="form-control"
                                placeholder="nombre@dominio.com"
                                maxlength="100">
                            <small class="form-text">
                                Escribe el usuario, presiona la barra espaciadora para agregar @ y luego escribe el dominio.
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

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i>
                        Guardar médico
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade" id="modalConfirmarEliminarMedico" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Eliminar médico</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="mensajeConfirmarEliminarMedico">
                ¿Deseas eliminar este médico?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-danger" id="btnConfirmarEliminarMedico">
                    Eliminar
                </button>
            </div>
        </div>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3">
    <div id="toastMedicos" class="toast text-bg-success border-0" role="status" aria-live="polite" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body" id="mensajeToastMedicos"></div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Cerrar"></button>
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
let medicosCargados = false;

const formulario = document.getElementById("formMedico");
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || "";

const tabla = document.getElementById("tablaMedicos");

const buscador = document.getElementById("buscarMedico");

const filtro = document.getElementById("filtroEspecialidad");

const selectEspecialidad = document.getElementById("especialidad");
const inputNombres = document.getElementById("nombres");
const inputApellidos = document.getElementById("apellidos");
const inputColegiado = document.getElementById("colegiado");
const inputTelefono = document.getElementById("telefono");
const inputCorreo = document.getElementById("correo");

let medicoPendienteEliminar = null;
const modalConfirmarEliminar = document.getElementById("modalConfirmarEliminarMedico");
const botonConfirmarEliminar = document.getElementById("btnConfirmarEliminarMedico");

function actualizarValidacionesMedico() {
    const validarNombre = (campo) => {
        const valor = campo.value.trim();
        if (/\p{N}/u.test(valor)) {
            campo.setCustomValidity("Este campo no puede contener números.");
        } else if (valor.length > 0 && valor.length < 3) {
            campo.setCustomValidity("Debe ingresar al menos 3 caracteres.");
        } else {
            campo.setCustomValidity("");
        }
    };

    validarNombre(inputNombres);
    validarNombre(inputApellidos);

    const colegiado = inputColegiado.value.trim();
    if (colegiado && !/^\d{1,5}$/.test(colegiado)) {
        inputColegiado.setCustomValidity("El número de colegiado debe tener hasta 5 dígitos.");
    } else if (colegiado && !medicosCargados) {
        inputColegiado.setCustomValidity("Espera a que se carguen los registros para validar el colegiado.");
    } else if (colegiado && medicos.some(medico =>
        String(medico.colegiado ?? "").trim() === colegiado &&
        Number(medico.id_medico) !== Number(medicoEditando)
    )) {
        inputColegiado.setCustomValidity("El número de colegiado ya está registrado.");
    } else {
        inputColegiado.setCustomValidity("");
    }

    const telefono = inputTelefono.value.trim();
    inputTelefono.setCustomValidity(
        telefono && !/^\d{4}-\d{4}$/.test(telefono)
            ? "El teléfono debe tener el formato 0000-0000."
            : ""
    );

    inputCorreo.setCustomValidity(
        inputCorreo.value.trim() && inputCorreo.validity.typeMismatch
            ? "Ingresa un correo electrónico válido."
            : ""
    );
}

function aplicarFormatoTelefono() {
    const digitos = inputTelefono.value.replace(/\D/g, "").slice(0, 8);
    inputTelefono.value = digitos.length > 4
        ? `${digitos.slice(0, 4)}-${digitos.slice(4)}`
        : digitos;
}

inputNombres.addEventListener("input", actualizarValidacionesMedico);
inputApellidos.addEventListener("input", actualizarValidacionesMedico);
inputColegiado.addEventListener("input", () => {
    inputColegiado.value = inputColegiado.value.replace(/\D/g, "").slice(0, 5);
    actualizarValidacionesMedico();
});
inputTelefono.addEventListener("input", () => {
    aplicarFormatoTelefono();
    actualizarValidacionesMedico();
});
inputCorreo.addEventListener("input", actualizarValidacionesMedico);
inputCorreo.addEventListener("keydown", evento => {
    if (evento.key !== " " && evento.code !== "Space") {
        return;
    }

    evento.preventDefault();
    const valor = inputCorreo.value.trim();
    if (valor && !valor.includes("@")) {
        inputCorreo.value = `${valor}@`;
        actualizarValidacionesMedico();
    }
});

function mostrarMensajeMedicos(mensaje, esExito) {
    const toast = document.getElementById("toastMedicos");
    document.getElementById("mensajeToastMedicos").textContent = mensaje;
    toast.classList.remove("text-bg-success", "text-bg-danger");
    toast.classList.add(esExito ? "text-bg-success" : "text-bg-danger");
    bootstrap.Toast.getOrCreateInstance(toast, { delay: 3000 }).show();
}

async function cargarEspecialidades() {

    selectEspecialidad.disabled = true;
    selectEspecialidad.innerHTML =
        '<option value="">Cargando especialidades...</option>';

    try {
        const respuesta = await fetch("especialidades_api.php");
        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            throw new Error(
                resultado.mensaje || "No se pudieron cargar las especialidades."
            );
        }

        if (!Array.isArray(resultado.datos)) {
            throw new Error("La respuesta de especialidades no tiene un formato válido.");
        }

        selectEspecialidad.innerHTML =
            '<option value="">Seleccione una especialidad</option>';
        filtro.innerHTML =
            '<option value="">Todas las especialidades</option>';

        resultado.datos.forEach(especialidad => {
            const nombre = String(especialidad.nombre ?? "").trim();

            if (!nombre) {
                return;
            }

            const opcion = document.createElement("option");
            opcion.value = String(especialidad.id_especialidad);
            opcion.textContent = nombre;
            selectEspecialidad.appendChild(opcion);

            const opcionFiltro = document.createElement("option");
            opcionFiltro.value = nombre;
            opcionFiltro.textContent = nombre;
            filtro.appendChild(opcionFiltro);
        });

        if (selectEspecialidad.options.length === 1) {
            selectEspecialidad.options[0].textContent =
                "No hay especialidades registradas";
            return;
        }

        selectEspecialidad.disabled = false;
    } catch (error) {
        console.error(error);
        selectEspecialidad.innerHTML =
            '<option value="">No se pudieron cargar las especialidades</option>';
    }
}


// ==========================================
// NUEVO MÉDICO
// ==========================================

function nuevoMedico() {

    medicoEditando = null;

    formulario.reset();
    actualizarValidacionesMedico();

    document.getElementById("tituloModal").textContent =
        "Registrar médico";

}


// ==========================================
// GUARDAR MÉDICO
// ==========================================

formulario.addEventListener("submit", async function(evento) {

    evento.preventDefault();
    actualizarValidacionesMedico();

    if (!formulario.checkValidity()) {
        formulario.reportValidity();
        return;
    }

    const medico = {
        accion: medicoEditando ? "editar" : "crear",
        id_medico: medicoEditando,
        nombres: document.getElementById("nombres").value.trim(),
        apellidos: document.getElementById("apellidos").value.trim(),
        colegiado: document.getElementById("colegiado").value.trim(),
        id_especialidad: selectEspecialidad.value,
        telefono: document.getElementById("telefono").value.trim(),
        correo: document.getElementById("correo").value.trim()
    };

    const botonGuardar = formulario.querySelector('button[type="submit"]');
    botonGuardar.disabled = true;

    try {
        const respuesta = await fetch("medicos_api.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify(medico)
        });
        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            throw new Error(resultado.mensaje || "No se pudo guardar el médico.");
        }

        formulario.reset();
        medicoEditando = null;
        actualizarValidacionesMedico();
        bootstrap.Modal.getOrCreateInstance(
            document.getElementById("modalMedico")
        ).hide();
        await cargarMedicos();
        mostrarMensajeMedicos(
            resultado.mensaje || "Médico guardado correctamente.",
            true
        );
    } catch (error) {
        console.error(error);
        mostrarMensajeMedicos(error.message, false);
    } finally {
        botonGuardar.disabled = false;
    }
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
                String(m.colegiado || "").toLowerCase().includes(texto)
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
                ${escaparHTML(m.nombres)}
                ${escaparHTML(m.apellidos)}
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
                    onclick="editarMedico(${Number(m.id_medico)})"
                    title="Editar médico">

                    <i class="bi bi-pencil"></i>

                </button>

                <button
                    type="button"
                    class="btn btn-sm btn-outline-danger"
                    onclick="eliminarMedico(${Number(m.id_medico)})"
                    title="Eliminar médico">

                    <i class="bi bi-trash"></i>

                </button>

            </td>

        </tr>

    `).join("");

}

async function cargarMedicos() {
    tabla.innerHTML = `
        <tr>
            <td colspan="6" class="text-center py-5">Cargando médicos...</td>
        </tr>`;

    try {
        const respuesta = await fetch("medicos_api.php");
        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error || !Array.isArray(resultado.datos)) {
            throw new Error(resultado.mensaje || "No se pudieron cargar los médicos.");
        }

        medicos = resultado.datos;
        medicosCargados = true;
        actualizarValidacionesMedico();
        mostrarMedicos();
    } catch (error) {
        console.error(error);
        medicosCargados = false;
        actualizarValidacionesMedico();
        tabla.innerHTML = `
            <tr>
                <td colspan="6" class="text-center py-5 text-danger">
                    ${escaparHTML(error.message)}
                </td>
            </tr>`;
    }
}


// ==========================================
// EDITAR MÉDICO
// ==========================================

function editarMedico(id) {

    const medico = medicos.find(m => Number(m.id_medico) === Number(id));

    if (!medico) return;

    medicoEditando = Number(id);

    document.getElementById("nombres").value =
        medico.nombres;

    document.getElementById("apellidos").value =
        medico.apellidos;

    document.getElementById("colegiado").value =
        medico.colegiado;

    selectEspecialidad.value = String(medico.id_especialidad);

    document.getElementById("telefono").value =
        medico.telefono;
    aplicarFormatoTelefono();

    document.getElementById("correo").value =
        medico.correo;
    actualizarValidacionesMedico();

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
    const medico = medicos.find(item => Number(item.id_medico) === Number(id));
    if (!medico) return;

    medicoPendienteEliminar = Number(id);
    document.getElementById("mensajeConfirmarEliminarMedico").textContent =
        `¿Deseas eliminar a ${medico.nombres} ${medico.apellidos}? Se borrarán también sus citas atendidas, consultas, facturas, pagos, horarios e historial. Solo se permite si no tiene citas pendientes, confirmadas o canceladas.`;
    bootstrap.Modal.getOrCreateInstance(modalConfirmarEliminar).show();
}

async function confirmarEliminarMedico() {
    if (medicoPendienteEliminar === null) return;

    const id = medicoPendienteEliminar;
    botonConfirmarEliminar.disabled = true;
    try {
        const respuesta = await fetch("medicos_api.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "X-CSRF-Token": csrfToken
            },
            body: JSON.stringify({
                accion: "eliminar",
                id_medico: id
            })
        });
        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            throw new Error(resultado.mensaje || "No se pudo eliminar el médico.");
        }

        medicoPendienteEliminar = null;
        bootstrap.Modal.getOrCreateInstance(modalConfirmarEliminar).hide();
        await cargarMedicos();
        mostrarMensajeMedicos(resultado.mensaje || "Médico eliminado correctamente.", true);
    } catch (error) {
        console.error(error);
        medicoPendienteEliminar = null;
        bootstrap.Modal.getOrCreateInstance(modalConfirmarEliminar).hide();
        mostrarMensajeMedicos(error.message, false);
    } finally {
        botonConfirmarEliminar.disabled = false;
    }
}


// ==========================================
// EVENTOS DE BÚSQUEDA Y FILTRO
// ==========================================

buscador.addEventListener("input", mostrarMedicos);

filtro.addEventListener("change", mostrarMedicos);
botonConfirmarEliminar.addEventListener("click", confirmarEliminarMedico);

cargarEspecialidades();
cargarMedicos();

</script>

</body>
</html>
