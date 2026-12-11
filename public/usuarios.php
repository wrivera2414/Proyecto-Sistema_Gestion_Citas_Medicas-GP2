<?php

require_once dirname(__DIR__) . '/views/sesion.php';
exigirAdministrador();

require_once dirname(__DIR__) . '/config/database.php';
require_once dirname(__DIR__) . '/controllers/usuarioscontroller.php';

$controlador = new UsuariosController();
$usuarios = $controlador->listar();

$conn = Database::getConnection();

$roles = $conn->query(
    "SELECT id_rol, nombre FROM roles ORDER BY id_rol"
)->fetchAll(PDO::FETCH_ASSOC);

$mensaje = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_SESSION['csrf_token'] ?? null;
    $tokenEnviado = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || $token === '' || !is_string($tokenEnviado)
        || !hash_equals($token, $tokenEnviado)) {
        http_response_code(403);
        $error = 'La sesión de seguridad venció. Recarga la página e inténtalo nuevamente.';
    } else {
        $accion = $_POST['accion'] ?? '';

        if ($accion === 'crear') {
            $resultado = $controlador->crear($_POST);

        } elseif ($accion === 'editar') {
            $resultado = $controlador->editar($_POST);

        } elseif ($accion === 'estado') {
            $resultado = $controlador->cambiarEstado($_POST);

        } else {
            $resultado = [
                'error' => true,
                'mensaje' => 'Acción no válida.'
            ];
        }

        if ($resultado['error']) {
            $error = $resultado['mensaje'];
        } else {
            header('Location: usuarios.php?mensaje=' . urlencode($resultado['mensaje']));
            exit;
        }
    }
}

if (isset($_GET['mensaje'])) {
    $mensaje = $_GET['mensaje'];
}

function escapar($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= escapar($csrfToken) ?>">
    <title>MediCitas | Gestión de usuarios</title>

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
                <h5>Gestión de usuarios</h5>
                <p>Administración de cuentas y permisos del sistema</p>
            </div>

            <div class="topbar-actions">
                <button class="icon-button" type="button" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                </button>
                <?php require dirname(__DIR__) . '/views/menu_usuario.php'; ?>
            </div>
        </header>

        <div class="container-fluid py-4">

            <?php if ($mensaje !== '' || $error !== ''): ?>
    <div id="notificacionInicial"
         data-tipo="<?= $error !== '' ? 'error' : 'success' ?>"
         data-mensaje="<?= escapar($error !== '' ? $error : $mensaje) ?>">
    </div>
<?php endif; ?>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="mb-3">
                        <i class="bi bi-person-plus"></i>
                        Registrar nuevo usuario
                    </h5>

                    <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= escapar($csrfToken) ?>">
                        <input type="hidden" name="accion" value="crear">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">Nombre completo</label>
                                <input type="text"
                                       name="nombre"
                                       class="form-control"
                                       maxlength="100"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email"
                                       name="correo"
                                       class="form-control"
                                       maxlength="100"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Contraseña</label>
                                <input type="password"
                                       name="password"
                                       class="form-control"
                                       minlength="8"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Rol</label>
                                <select name="id_rol" class="form-select" required>
                                    <option value="">Seleccionar rol</option>

                                    <?php foreach ($roles as $rol): ?>
                                        <option value="<?= (int)$rol['id_rol'] ?>">
                                            <?= escapar($rol['nombre']) ?>
                                        </option>
                                    <?php endforeach; ?>

                                </select>
                            </div>

                            <div class="col-12">
                                <button type="submit" class="btn btn-success">
                                    <i class="bi bi-person-plus"></i>
                                    Registrar usuario
                                </button>
                            </div>

                        </div>
                    </form>

                </div>
            </div>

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
                                        <td><?= (int)$u['id_usuario'] ?></td>
                                        <td><?= escapar($u['nombre']) ?></td>
                                        <td><?= escapar($u['correo']) ?></td>
                                        <td><?= escapar($u['rol']) ?></td>

                                        <td>
                                            <?php if ($u['estado'] === 'activo'): ?>
                                                <span class="badge bg-success">Activo</span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">Inactivo</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <button type="button"
                                                    class="btn btn-sm btn-primary"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#editar<?= (int)$u['id_usuario'] ?>">
                                                <i class="bi bi-pencil"></i>
                                                Editar
                                            </button>

                                            <?php if ((int)$u['id_usuario'] !== (int)$usuarioId): ?>
                                                <form method="POST" class="d-inline">
                                                    <input type="hidden" name="csrf_token" value="<?= escapar($csrfToken) ?>">
                                                    <input type="hidden" name="accion" value="estado">
                                                    <input type="hidden" name="id_usuario"
                                                           value="<?= (int)$u['id_usuario'] ?>">

                                                    <input type="hidden" name="estado"
                                                           value="<?= $u['estado'] === 'activo' ? 'inactivo' : 'activo' ?>">

                                                    <button type="button"
                                                            class="btn btn-sm <?= $u['estado'] === 'activo' ? 'btn-danger' : 'btn-success' ?>"
                                                            data-estado="<?= $u['estado'] === 'activo' ? 'inactivo' : 'activo' ?>"
                                                            data-nombre="<?= escapar($u['nombre']) ?>"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#modalConfirmarEstadoUsuario">
                                                        <?= $u['estado'] === 'activo' ? 'Desactivar' : 'Activar' ?>
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                    </tr>

                                    <div class="modal fade"
                                         id="editar<?= (int)$u['id_usuario'] ?>"
                                         tabindex="-1">

                                        <div class="modal-dialog">
                                            <div class="modal-content">

                                                <form method="POST">
                                                    <input type="hidden" name="csrf_token" value="<?= escapar($csrfToken) ?>">

                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Editar usuario</h5>
                                                        <button type="button"
                                                                class="btn-close"
                                                                data-bs-dismiss="modal"></button>
                                                    </div>

                                                    <div class="modal-body">

                                                        <input type="hidden" name="accion" value="editar">
                                                        <input type="hidden" name="id_usuario"
                                                               value="<?= (int)$u['id_usuario'] ?>">

                                                        <label class="form-label">Nombre</label>
                                                        <input type="text"
                                                               name="nombre"
                                                               class="form-control mb-3"
                                                               maxlength="100"
                                                               value="<?= escapar($u['nombre']) ?>"
                                                               required>

                                                        <label class="form-label">Correo</label>
                                                        <input type="email"
                                                               name="correo"
                                                               class="form-control mb-3"
                                                               maxlength="100"
                                                               value="<?= escapar($u['correo']) ?>"
                                                               required>

                                                        <label class="form-label">Rol</label>
                                                        <select name="id_rol" class="form-select" required>
                                                            <?php foreach ($roles as $rol): ?>
                                                                <option value="<?= (int)$rol['id_rol'] ?>"
                                                                    <?= (int)$u['id_rol'] === (int)$rol['id_rol'] ? 'selected' : '' ?>>
                                                                    <?= escapar($rol['nombre']) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>

                                                    </div>

                                                    <div class="modal-footer">
                                                        <button type="button"
                                                                class="btn btn-secondary"
                                                                data-bs-dismiss="modal">
                                                            Cancelar
                                                        </button>

                                                        <button type="submit" class="btn btn-primary">
                                                            Guardar cambios
                                                        </button>
                                                    </div>

                                                </form>

                                            </div>
                                        </div>
                                    </div>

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

<div class="modal fade" id="modalConfirmarEstadoUsuario" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="tituloConfirmarEstadoUsuario">Cambiar estado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body" id="mensajeConfirmarEstadoUsuario"></div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn" id="btnConfirmarEstadoUsuario">Confirmar</button>
            </div>
        </div>
    </div>
</div>

<!-- Contenedor de notificaciones -->
<div class="toast-container position-fixed top-0 end-0 p-3"
     style="z-index: 1100;">
    <div id="notificacionToast"
         class="toast align-items-center border-0"
         role="alert"
         aria-live="assertive"
         aria-atomic="true">
        <div class="d-flex">
            <div id="mensajeToast" class="toast-body"></div>
            <button type="button"
                    class="btn-close btn-close-white me-2 m-auto"
                    data-bs-dismiss="toast">
            </button>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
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
// Mostrar la notificación que llega desde PHP
const notificacionInicial = document.getElementById('notificacionInicial');

if (notificacionInicial) {
    const mensaje = notificacionInicial.dataset.mensaje;
    const tipo = notificacionInicial.dataset.tipo;

    mostrarNotificacion(mensaje, tipo);
}

let formularioEstadoPendiente = null;
const modalEstadoUsuario = document.getElementById('modalConfirmarEstadoUsuario');
const tituloEstadoUsuario = document.getElementById('tituloConfirmarEstadoUsuario');
const mensajeEstadoUsuario = document.getElementById('mensajeConfirmarEstadoUsuario');
const botonConfirmarEstadoUsuario = document.getElementById('btnConfirmarEstadoUsuario');

document.querySelectorAll('[data-bs-target="#modalConfirmarEstadoUsuario"]').forEach((boton) => {
    boton.addEventListener('click', () => {
        formularioEstadoPendiente = boton.closest('form');
        if (!formularioEstadoPendiente) return;

        const activar = boton.dataset.estado === 'activo';
        const nombre = boton.dataset.nombre;
        tituloEstadoUsuario.textContent = activar ? 'Activar usuario' : 'Desactivar usuario';
        mensajeEstadoUsuario.textContent = activar
            ? `¿Deseas activar la cuenta de ${nombre}?`
            : `¿Deseas desactivar la cuenta de ${nombre}?`;
        botonConfirmarEstadoUsuario.textContent = activar ? 'Activar' : 'Desactivar';
        botonConfirmarEstadoUsuario.classList.remove('btn-primary', 'btn-success', 'btn-danger');
        botonConfirmarEstadoUsuario.classList.add(activar ? 'btn-success' : 'btn-danger');
    });
});

botonConfirmarEstadoUsuario.addEventListener('click', () => {
    if (!formularioEstadoPendiente) return;

    botonConfirmarEstadoUsuario.disabled = true;
    formularioEstadoPendiente.requestSubmit();
});

modalEstadoUsuario.addEventListener('hidden.bs.modal', () => {
    formularioEstadoPendiente = null;
    botonConfirmarEstadoUsuario.disabled = false;
});
</script>

</body>
</html>
