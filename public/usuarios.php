
<?php

require_once dirname(__DIR__) . '/views/sesion.php';
exigirAdministrador();

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/controllers/usuarioscontroller.php';

$controlador = new UsuariosController();
$conn = Database::getConnection();

$usuarios = $controlador->listar();

$roles = $conn->query(
    "SELECT id_rol, nombre FROM roles ORDER BY id_rol"
)->fetchAll(PDO::FETCH_ASSOC);

$mensaje = '';
$error = '';

/* =========================================
   PROCESAMIENTO DE ACCIONES
========================================= */

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $accion = $_POST['accion'] ?? '';

    if ($accion === 'crear') {

        $resultado = $controlador->crear($_POST);

    } elseif ($accion === 'editar') {

        $resultado = $controlador->editar($_POST);

    } elseif ($accion === 'estado') {

        $resultado = $controlador->cambiarEstado($_POST);

    } elseif ($accion === 'eliminar') {

        $idUsuarioEliminar = (int)($_POST['id_usuario'] ?? 0);

        // Evitar que el administrador elimine su propia cuenta
        if ($idUsuarioEliminar === (int)$usuarioId) {

            $resultado = [
                'error' => true,
                'mensaje' => 'No puedes eliminar tu propia cuenta.'
            ];

        } elseif ($idUsuarioEliminar <= 0) {

            $resultado = [
                'error' => true,
                'mensaje' => 'Usuario no válido.'
            ];

        } else {

            try {

                $stmt = $conn->prepare(
                    "DELETE FROM usuarios WHERE id_usuario = :id"
                );

                $stmt->execute([
                    ':id' => $idUsuarioEliminar
                ]);

                if ($stmt->rowCount() > 0) {
                    $resultado = [
                        'error' => false,
                        'mensaje' => 'Usuario eliminado correctamente.'
                    ];
                } else {
                    $resultado = [
                        'error' => true,
                        'mensaje' => 'No se encontró el usuario que deseas eliminar.'
                    ];
                }

            } catch (PDOException $e) {

                $resultado = [
                    'error' => true,
                    'mensaje' => 'No se pudo eliminar el usuario. Puede tener registros relacionados en el sistema.'
                ];
            }
        }

    } else {

        $resultado = [
            'error' => true,
            'mensaje' => 'Acción no válida.'
        ];
    }

    if ($resultado['error']) {

        $error = $resultado['mensaje'];

    } else {

        header(
            'Location: usuarios.php?mensaje=' .
            urlencode($resultado['mensaje'])
        );
        exit;
    }
}

/* =========================================
   MENSAJES
========================================= */

if (isset($_GET['mensaje'])) {
    $mensaje = $_GET['mensaje'];
}

/* =========================================
   FUNCIÓN PARA ESCAPAR TEXTO
========================================= */

function escapar($valor): string
{
    return htmlspecialchars(
        (string)$valor,
        ENT_QUOTES,
        'UTF-8'
    );
}

?>

<!DOCTYPE html>
<html lang="es">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>MediCitas | Gestión de usuarios</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="css/estilos.css">

</head>

<body>

<div class="app-container">

    <!-- MENÚ LATERAL -->
    <?php require dirname(__DIR__) . '/views/sidebar.php'; ?>

    <main class="main-content">

        <!-- =================================
             ENCABEZADO
        ================================== -->

        <header class="topbar">

            <div>
                <h5>Gestión de usuarios</h5>
                <p>Administración de cuentas y permisos del sistema</p>
            </div>

            <!-- PERFIL DEL ADMINISTRADOR -->

            <div class="dropdown">

                <div
                    class="profile"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    style="cursor: pointer;"
                >

                    <div class="profile-avatar">
                        <?= escapar($iniciales) ?>
                    </div>

                    <div>
                        <strong><?= escapar($nombreUsuario) ?></strong>
                        <small><?= escapar($rolUsuario) ?></small>
                    </div>

                </div>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2">

                    <li class="px-3 py-2">

                        <strong><?= escapar($nombreUsuario) ?></strong>
                        <br>

                        <small class="text-secondary">
                            <?= escapar($rolUsuario) ?>
                        </small>

                    </li>

                    <?php if ($correoUsuario !== ''): ?>

                        <li>
                            <span class="dropdown-item-text small text-secondary">
                                <?= escapar($correoUsuario) ?>
                            </span>
                        </li>

                    <?php endif; ?>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <a class="dropdown-item" href="menu.php">
                            <i class="bi bi-grid me-2"></i>
                            Dashboard
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="pacientes.php">
                            <i class="bi bi-people me-2"></i>
                            Pacientes
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="medicos.php">
                            <i class="bi bi-person-badge me-2"></i>
                            Médicos
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="especialidades.php">
                            <i class="bi bi-clipboard2-pulse me-2"></i>
                            Especialidades
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="consultas.php">
                            <i class="bi bi-clipboard2-heart me-2"></i>
                            Consultas
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="citas.php">
                            <i class="bi bi-calendar-check me-2"></i>
                            Citas médicas
                        </a>
                    </li>

                    <li>
                        <a class="dropdown-item" href="facturacion.php">
                            <i class="bi bi-receipt me-2"></i>
                            Facturación
                        </a>
                    </li>

                    <li><hr class="dropdown-divider"></li>

                    <li>
                        <button
                            type="button"
                            class="dropdown-item text-danger btn-cerrar-sesion"
                        >
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Cerrar sesión
                        </button>
                    </li>

                </ul>

            </div>

        </header>

        <!-- =================================
             CONTENIDO PRINCIPAL
        ================================== -->

        <div class="container-fluid py-4">

            <!-- FORMULARIO DE REGISTRO -->

            <div class="card border-0 shadow-sm mb-4">

                <div class="card-body p-4">

                    <h5 class="mb-3">
                        <i class="bi bi-person-plus"></i>
                        Registrar nuevo usuario
                    </h5>

                    <form method="POST">

                        <input
                            type="hidden"
                            name="accion"
                            value="crear"
                        >

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label class="form-label">
                                    Nombre completo
                                </label>

                                <input
                                    type="text"
                                    name="nombre"
                                    class="form-control"
                                    maxlength="100"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Correo electrónico
                                </label>

                                <input
                                    type="email"
                                    name="correo"
                                    class="form-control"
                                    maxlength="100"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Contraseña
                                </label>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    minlength="8"
                                    required
                                >

                            </div>

                            <div class="col-md-6">

                                <label class="form-label">
                                    Rol
                                </label>

                                <select
                                    name="id_rol"
                                    class="form-select"
                                    required
                                >

                                    <option value="">
                                        Seleccionar rol
                                    </option>

                                    <?php foreach ($roles as $rol): ?>

                                        <option value="<?= (int)$rol['id_rol'] ?>">
                                            <?= escapar($rol['nombre']) ?>
                                        </option>

                                    <?php endforeach; ?>

                                </select>

                            </div>

                            <div class="col-12">

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >

                                    <i class="bi bi-person-plus"></i>
                                    Registrar usuario

                                </button>

                            </div>

                        </div>

                    </form>

                </div>

            </div>

            <!-- =================================
                 TABLA DE USUARIOS
            ================================== -->

            <div class="card border-0 shadow-sm">

                <div class="card-body p-4">

                    <h5 class="mb-3">
                        <i class="bi bi-people"></i>
                        Usuarios registrados
                    </h5>

                    <div class="table-responsive">

                        <table class="table table-hover align-middle">

                            <thead class="table-light">

                                <tr>
                                    <th>ID</th>
                                    <th>Nombre</th>
                                    <th>Correo</th>
                                    <th>Rol</th>
                                    <th>Estado</th>
                                    <th>Acciones</th>
                                </tr>

                            </thead>

                            <tbody>

                                <?php foreach ($usuarios as $u): ?>

                                    <tr>

                                        <td>
                                            <?= (int)$u['id_usuario'] ?>
                                        </td>

                                        <td>
                                            <?= escapar($u['nombre']) ?>
                                        </td>

                                        <td>
                                            <?= escapar($u['correo']) ?>
                                        </td>

                                        <td>
                                            <?= escapar($u['rol']) ?>
                                        </td>

                                        <td>

                                            <?php if ($u['estado'] === 'activo'): ?>

                                                <span class="badge bg-success">
                                                    Activo
                                                </span>

                                            <?php else: ?>

                                                <span class="badge bg-secondary">
                                                    Inactivo
                                                </span>

                                            <?php endif; ?>

                                        </td>

                                        <!-- ACCIONES -->

                                        <td class="text-nowrap">

                                            <!-- BOTÓN EDITAR -->

                                            <button
                                                type="button"
                                                class="btn btn-sm btn-primary"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editar<?= (int)$u['id_usuario'] ?>"
                                            >

                                                <i class="bi bi-pencil"></i>
                                                Editar

                                            </button>

                                            <?php if ((int)$u['id_usuario'] !== (int)$usuarioId): ?>

                                                <!-- BOTÓN ACTIVAR / DESACTIVAR -->

                                                <form
                                                    method="POST"
                                                    class="d-inline"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="accion"
                                                        value="estado"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_usuario"
                                                        value="<?= (int)$u['id_usuario'] ?>"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="estado"
                                                        value="<?= $u['estado'] === 'activo' ? 'inactivo' : 'activo' ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm <?= $u['estado'] === 'activo' ? 'btn-danger' : 'btn-success' ?>"
                                                        onclick="return confirm('¿Deseas cambiar el estado de esta cuenta?')"
                                                    >

                                                        <?= $u['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?>

                                                    </button>

                                                </form>

                                                <!-- BOTÓN ELIMINAR -->

                                                <form
                                                    method="POST"
                                                    class="d-inline"
                                                    onsubmit="return confirm('¿Estás seguro de eliminar permanentemente este usuario? Esta acción no se puede deshacer.');"
                                                >

                                                    <input
                                                        type="hidden"
                                                        name="accion"
                                                        value="eliminar"
                                                    >

                                                    <input
                                                        type="hidden"
                                                        name="id_usuario"
                                                        value="<?= (int)$u['id_usuario'] ?>"
                                                    >

                                                    <button
                                                        type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                    >

                                                        <i class="bi bi-trash"></i>
                                                        Eliminar

                                                    </button>

                                                </form>

                                            <?php endif; ?>

                                        </td>

                                    </tr>

                                <?php endforeach; ?>

                                <?php if (empty($usuarios)): ?>

                                    <tr>

                                        <td colspan="6" class="text-center">
                                            No hay usuarios registrados.
                                        </td>

                                    </tr>

                                <?php endif; ?>

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>

    </main>

</div>

<!-- =================================
     MODALES PARA EDITAR USUARIOS
================================== -->

<?php foreach ($usuarios as $u): ?>

    <div
        class="modal fade"
        id="editar<?= (int)$u['id_usuario'] ?>"
        tabindex="-1"
        aria-hidden="true"
    >

        <div class="modal-dialog">

            <div class="modal-content">

                <form method="POST">

                    <div class="modal-header">

                        <h5 class="modal-title">
                            Editar usuario
                        </h5>

                        <button
                            type="button"
                            class="btn-close"
                            data-bs-dismiss="modal"
                        ></button>

                    </div>

                    <div class="modal-body">

                        <input
                            type="hidden"
                            name="accion"
                            value="editar"
                        >

                        <input
                            type="hidden"
                            name="id_usuario"
                            value="<?= (int)$u['id_usuario'] ?>"
                        >

                        <label class="form-label">
                            Nombre
                        </label>

                        <input
                            type="text"
                            name="nombre"
                            class="form-control mb-3"
                            maxlength="100"
                            value="<?= escapar($u['nombre']) ?>"
                            required
                        >

                        <label class="form-label">
                            Correo
                        </label>

                        <input
                            type="email"
                            name="correo"
                            class="form-control mb-3"
                            maxlength="100"
                            value="<?= escapar($u['correo']) ?>"
                            required
                        >

                        <label class="form-label">
                            Rol
                        </label>

                        <select
                            name="id_rol"
                            class="form-select"
                            required
                        >

                            <?php foreach ($roles as $rol): ?>

                                <option
                                    value="<?= (int)$rol['id_rol'] ?>"
                                    <?= (int)$u['id_rol'] === (int)$rol['id_rol'] ? 'selected' : '' ?>
                                >

                                    <?= escapar($rol['nombre']) ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-bs-dismiss="modal"
                        >
                            Cancelar
                        </button>

                        <button
                            type="submit"
                            class="btn btn-primary"
                        >
                            Guardar cambios
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

<?php endforeach; ?>

<!-- =================================
     NOTIFICACIONES
================================== -->

<?php if ($mensaje !== '' || $error !== ''): ?>

    <div
        id="notificacionInicial"
        data-tipo="<?= $error !== '' ? 'error' : 'success' ?>"
        data-mensaje="<?= escapar($error !== '' ? $error : $mensaje) ?>"
    ></div>

<?php endif; ?>

<div
    class="toast-container position-fixed top-0 end-0 p-3"
    style="z-index: 1100;"
>

    <div
        id="notificacionToast"
        class="toast align-items-center border-0"
        role="alert"
        aria-live="assertive"
        aria-atomic="true"
    >

        <div class="d-flex">

            <div
                id="mensajeToast"
                class="toast-body"
            ></div>

            <button
                type="button"
                class="btn-close btn-close-white me-2 m-auto"
                data-bs-dismiss="toast"
            ></button>

        </div>

    </div>

</div>

<!-- =================================
     SCRIPTS
================================== -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* NOTIFICACIONES */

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

    const toast = bootstrap.Toast.getOrCreateInstance(
        toastElemento,
        {
            delay: 3000
        }
    );

    toast.show();
}

/* MOSTRAR MENSAJES PHP */

const notificacionInicial = document.getElementById('notificacionInicial');

if (notificacionInicial) {

    const mensaje = notificacionInicial.dataset.mensaje;
    const tipo = notificacionInicial.dataset.tipo;

    mostrarNotificacion(mensaje, tipo);
}

/* CERRAR SESIÓN */

document.addEventListener('DOMContentLoaded', () => {

    const botonesLogout = document.querySelectorAll('.btn-cerrar-sesion');

    botonesLogout.forEach((btn) => {

        btn.addEventListener('click', async () => {

            btn.disabled = true;

            try {

                const resp = await fetch('logout.php', {
                    method: 'POST'
                });

                const data = await resp.json().catch(() => ({}));

                if (resp.ok && !data.error) {

                    window.location.href = 'login.php';

                } else {

                    alert(data.mensaje || 'No se pudo cerrar la sesión.');
                    btn.disabled = false;

                }

            } catch (error) {

                alert('Error de conexión al cerrar sesión.');
                btn.disabled = false;

            }

        });

    });

});

</script>

</body>
</html>
