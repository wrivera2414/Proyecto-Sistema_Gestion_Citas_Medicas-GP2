<?php
require_once dirname(__DIR__) . '/views/sesion.php';
require_once dirname(__DIR__) . '/models/PacienteModel.php';

$pacientes = [];
$errorDb = null;
$fechaHoy = new DateTimeImmutable('today');
$anioMinimoNacimiento = (int) $fechaHoy->format('Y') - 100;
$mesMinimoNacimiento = (int) $fechaHoy->format('n');
$primerDiaMesMinimo = new DateTimeImmutable(sprintf('%04d-%02d-01', $anioMinimoNacimiento, $mesMinimoNacimiento));
$ultimoDiaMesMinimo = (int) $primerDiaMesMinimo->modify('+1 month -1 day')->format('j');
$fechaNacimientoMinima = $primerDiaMesMinimo->setDate(
    $anioMinimoNacimiento,
    $mesMinimoNacimiento,
    min((int) $fechaHoy->format('j'), $ultimoDiaMesMinimo)
)->format('Y-m-d');
$fechaNacimientoMaxima = $fechaHoy->format('Y-m-d');

try {
    $pacienteModel = new PacienteModel();
    $pacientes = $pacienteModel->obtenerTodos();
} catch (Throwable $e) {
    $errorDb = $e->getMessage();
}

function normalizarSexo(?string $sexo): array
{
    $valor = strtolower(trim((string) $sexo));

    return match ($valor) {
        'm', 'masculino' => ['clave' => 'masculino', 'texto' => 'Masculino'],
        'f', 'femenino'  => ['clave' => 'femenino',  'texto' => 'Femenino'],
        'o', 'otro'      => ['clave' => 'otro',      'texto' => 'Otro'],
        default          => ['clave' => $valor,      'texto' => $valor !== '' ? ucfirst($valor) : 'No especificado'],
    };
}

function formatearFecha(?string $fecha): string
{
    if ($fecha === null || trim($fecha) === '' || $fecha === '0000-00-00') {
        return '-';
    }

    $timestamp = strtotime($fecha);
    return $timestamp ? date('d/m/Y', $timestamp) : $fecha;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Gestión de pacientes</title>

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

        <div class="dropup mt-auto">
            <div class="sidebar-footer"
                 role="button"
                 data-bs-toggle="dropdown"
                 aria-expanded="false"
                 style="cursor: pointer;">
                <div class="user-avatar"><?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?></div>
                <div>
                    <strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></strong>
                    <small><?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?></small>
                </div>
                <i class="bi bi-three-dots"></i>
            </div>

            <ul class="dropdown-menu dropdown-menu-end shadow-sm w-100 mb-2">
                <?php if ($correoUsuario !== ''): ?>
                    <li>
                        <span class="dropdown-item-text small text-secondary">
                            <?= htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                <?php endif; ?>
                <li>
                    <button type="button"
                            class="dropdown-item text-danger d-flex align-items-center gap-2 btn-cerrar-sesion">
                        <i class="bi bi-box-arrow-right"></i>
                        Cerrar sesión
                    </button>
                </li>
            </ul>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h5>Gestión de pacientes</h5>
                <p>Administra la información de los pacientes registrados</p>
            </div>

            <div class="topbar-actions">
                <button class="icon-button" type="button" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="dropdown">
                    <div class="profile"
                         role="button"
                         data-bs-toggle="dropdown"
                         aria-expanded="false"
                         style="cursor: pointer;">
                        <div class="profile-avatar"><?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?></div>
                        <div>
                            <strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></strong>
                            <small><?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?></small>
                        </div>
                    </div>

                    <ul class="dropdown-menu dropdown-menu-end shadow-sm mt-2">
                        <?php if ($correoUsuario !== ''): ?>
                            <li>
                                <span class="dropdown-item-text small text-secondary">
                                    <?= htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') ?>
                                </span>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                        <?php endif; ?>
                        <li>
                            <button type="button"
                                    class="dropdown-item text-danger d-flex align-items-center gap-2 btn-cerrar-sesion">
                                <i class="bi bi-box-arrow-right"></i>
                                Cerrar sesión
                            </button>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <section class="appointments-section">

            <div id="notificacionesPacientes" class="mb-3" aria-live="polite"></div>

            <div class="section-heading">
                <div>
                    <h5>Directorio de pacientes</h5>
                    <p>Consulta y administra los registros de pacientes (<?= count($pacientes) ?> registrados)</p>
                </div>

                <button class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalPaciente">
                    <i class="bi bi-plus-lg"></i>
                    Nuevo paciente
                </button>
            </div>

            <?php if ($errorDb !== null): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    Error al cargar los pacientes: <?= htmlspecialchars($errorDb, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-7">
                    <label for="buscarPaciente" class="form-label">
                        Buscar paciente
                    </label>

                    <div class="input-group">
                        <span class="input-group-text">
                            <i class="bi bi-search"></i>
                        </span>

                        <input
                            type="search"
                            id="buscarPaciente"
                            class="form-control"
                            placeholder="Identidad o Nombre del paciente">
                    </div>
                </div>

                <div class="col-md-5">
                    <label for="filtroSexo" class="form-label">
                        Filtrar por sexo
                    </label>

                    <select id="filtroSexo" class="form-select">
                        <option value="">Todos</option>
                        <option value="masculino">Masculino</option>
                        <option value="femenino">Femenino</option>
                        <option value="otro">Otro</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table appointments-table align-middle">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Identidad</th>
                            <th>Teléfono</th>
                            <th>Fecha de nacimiento</th>
                            <th>Sexo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>

                    <tbody id="tablaPacientes">
                        <?php if (empty($pacientes)): ?>
                            <tr>
                                <td colspan="6" class="text-center py-5 text-secondary">
                                    <i class="bi bi-people fs-2 d-block mb-2"></i>
                                    Todavía no hay pacientes registrados.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($pacientes as $p): ?>
                                <?php
                                $nombreCompleto = trim(($p['nombres'] ?? '') . ' ' . ($p['apellidos'] ?? ''));
                                $identidad      = trim((string) ($p['identidad'] ?? ''));
                                $telefono       = trim((string) ($p['telefono'] ?? ''));
                                $direccion      = trim((string) ($p['direccion'] ?? ''));
                                $sexoInfo       = normalizarSexo($p['sexo'] ?? null);
                                $fechaNac       = formatearFecha($p['fecha_nacimiento'] ?? null);
                                ?>

                                <tr class="fila-paciente"
    data-id="<?= (int) $p['id_paciente'] ?>"
    data-nombres="<?= htmlspecialchars((string) ($p['nombres'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-apellidos="<?= htmlspecialchars((string) ($p['apellidos'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-identidad="<?= htmlspecialchars((string) ($p['identidad'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-telefono="<?= htmlspecialchars((string) ($p['telefono'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-fecha-nacimiento="<?= htmlspecialchars((string) ($p['fecha_nacimiento'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-direccion="<?= htmlspecialchars((string) ($p['direccion'] ?? ''), ENT_QUOTES, 'UTF-8') ?>"
    data-busqueda="<?= htmlspecialchars(strtolower($nombreCompleto . ' ' . $identidad), ENT_QUOTES, 'UTF-8') ?>"
    data-sexo="<?= htmlspecialchars($sexoInfo['clave'], ENT_QUOTES, 'UTF-8') ?>">
    <td>
        <strong><?= htmlspecialchars($nombreCompleto, ENT_QUOTES, 'UTF-8') ?></strong>
        <?php if ($direccion !== ''): ?>
            <small class="d-block text-secondary">
                <?= htmlspecialchars($direccion, ENT_QUOTES, 'UTF-8') ?>
            </small>
        <?php endif; ?>
    </td>
    <td><?= $identidad !== '' ? htmlspecialchars($identidad, ENT_QUOTES, 'UTF-8') : '-' ?></td>
    <td><?= $telefono !== '' ? htmlspecialchars($telefono, ENT_QUOTES, 'UTF-8') : '-' ?></td>
    <td><?= htmlspecialchars($fechaNac, ENT_QUOTES, 'UTF-8') ?></td>
    <td>
        <span class="badge bg-light text-dark border">
            <?= htmlspecialchars($sexoInfo['texto'], ENT_QUOTES, 'UTF-8') ?>
        </span>
    </td>
    <td>
        <button type="button"
                class="btn btn-sm btn-outline-primary me-1 btn-editar"
                data-id="<?= (int) $p['id_paciente'] ?>"
                title="Editar">
            <i class="bi bi-pencil"></i>
        </button>
        <button type="button"
                class="btn btn-sm btn-outline-danger btn-eliminar"
                data-id="<?= (int) $p['id_paciente'] ?>"
                title="Eliminar">
            <i class="bi bi-trash"></i>
        </button>
    </td>
</tr>
                                    
                            <?php endforeach; ?>

                            <tr id="sinResultados" class="d-none">
                                <td colspan="6" class="text-center py-4 text-secondary">
                                    <i class="bi bi-search fs-4 d-block mb-2"></i>
                                    No se encontraron pacientes que coincidan con la búsqueda.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

        </section>

        <footer class="footer">
            MediCitas © 2026 · Sistema de gestión de citas médicas
        </footer>

    </main>
</div>

<div class="modal fade" id="modalPaciente" tabindex="-1"
    aria-labelledby="tituloModalPaciente" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <div>
                    <h5 class="modal-title" id="tituloModalPaciente">
                        Registrar paciente
                    </h5>
                    <small class="text-secondary">
                        Completa la información personal
                    </small>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Cerrar">
                </button>
            </div>

            <form id="formPaciente" novalidate>
                <div class="modal-body">
                    <div class="form-feedback mb-3" data-form-feedback aria-live="polite"></div>
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nombres" class="form-label">
                                Nombres *
                            </label>
                            <input type="text" class="form-control"
                                id="nombres" name="nombres"
                                required maxlength="100">
                            <div class="invalid-feedback">Ingresa los nombres sin números.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">
                                Apellidos *
                            </label>
                            <input type="text" class="form-control"
                                id="apellidos" name="apellidos"
                                required maxlength="100">
                            <div class="invalid-feedback">Ingresa los apellidos sin números.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="identidad" class="form-label">
                                Identidad
                            </label>
                            <input type="text" class="form-control"
                                id="identidad" name="identidad"
                                inputmode="numeric" placeholder="0000-0000-00000"
                                maxlength="15" autocomplete="off">
                            <div class="invalid-feedback">La identidad debe tener el formato 0000-0000-00000.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">
                                Teléfono
                            </label>
                            <input type="tel" class="form-control"
                                id="telefono" name="telefono"
                                inputmode="numeric" placeholder="0000-0000"
                                maxlength="9">
                            <div class="invalid-feedback">El teléfono debe tener el formato 0000-0000.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_nacimiento" class="form-label">
                                Fecha de nacimiento
                            </label>
                            <input type="date" class="form-control"
                                id="fecha_nacimiento"
                                name="fecha_nacimiento"
                                min="<?= $fechaNacimientoMinima ?>"
                                max="<?= $fechaNacimientoMaxima ?>">
                            <div class="invalid-feedback">La fecha debe estar entre hoy y la fecha de hace 100 años.</div>
                        </div>

                        <div class="col-md-6">
                            <label for="sexo" class="form-label">
                                Sexo
                            </label>
                            <select class="form-select" id="sexo" name="sexo">
                                <option value="">Seleccionar</option>
                                <option value="masculino">Masculino</option>
                                <option value="femenino">Femenino</option>
                                <option value="otro">Otro</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="direccion" class="form-label">
                                Dirección
                            </label>
                            <textarea class="form-control"
                                id="direccion" name="direccion"
                                rows="3" maxlength="200"></textarea>
                            <div class="invalid-feedback">La dirección no puede superar 200 caracteres.</div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-person-plus"></i>
                        Guardar paciente
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputBuscar = document.getElementById('buscarPaciente');
    const selectSexo = document.getElementById('filtroSexo');
    const filas = document.querySelectorAll('#tablaPacientes tr.fila-paciente');
    const filaSinResultados = document.getElementById('sinResultados');

    function filtrarTabla() {
        const texto = (inputBuscar?.value || '').trim().toLowerCase();
        const sexo = (selectSexo?.value || '').trim().toLowerCase();
        let visibles = 0;

        filas.forEach((fila) => {
            const coincideTexto = texto === '' || (fila.dataset.busqueda || '').includes(texto);
            const coincideSexo = sexo === '' || (fila.dataset.sexo || '') === sexo;
            const mostrar = coincideTexto && coincideSexo;

            fila.classList.toggle('d-none', !mostrar);
            if (mostrar) visibles++;
        });

        if (filaSinResultados) {
            filaSinResultados.classList.toggle('d-none', visibles > 0);
        }
    }

    inputBuscar?.addEventListener('input', filtrarTabla);
    selectSexo?.addEventListener('change', filtrarTabla);

});
</script>

<!-- Modal Editar Paciente -->
<div class="modal fade" id="modalEditarPaciente" tabindex="-1" aria-labelledby="tituloModalEditarPaciente" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <form id="formEditarPaciente" novalidate>
        <div class="modal-header">
          <h5 class="modal-title" id="tituloModalEditarPaciente">
            <i class="bi bi-pencil-square me-2"></i>Editar paciente
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>

        <div class="modal-body">
          <div class="form-feedback mb-3" data-form-feedback aria-live="polite"></div>
          <!-- ID oculto del paciente a actualizar -->
          <input type="hidden" id="edit_id_paciente" name="id_paciente">

          <div class="row g-3">
            <div class="col-md-6">
              <label for="edit_identidad" class="form-label">Identidad</label>
              <input type="text" class="form-control" id="edit_identidad" inputmode="numeric"
                     placeholder="0000-0000-00000" maxlength="15" disabled>
            </div>

            <div class="col-md-6">
              <label for="edit_telefono" class="form-label">Teléfono</label>
              <input type="tel" class="form-control" id="edit_telefono" name="telefono" inputmode="numeric" placeholder="0000-0000" maxlength="9">
              <div class="invalid-feedback">El teléfono debe tener el formato 0000-0000.</div>
            </div>

            <div class="col-md-6">
              <label for="edit_nombres" class="form-label">Nombres</label>
              <input type="text" class="form-control" id="edit_nombres" name="nombres" required maxlength="100">
              <div class="invalid-feedback">Ingresa los nombres sin números.</div>
            </div>

            <div class="col-md-6">
              <label for="edit_apellidos" class="form-label">Apellidos</label>
              <input type="text" class="form-control" id="edit_apellidos" name="apellidos" required maxlength="100">
              <div class="invalid-feedback">Ingresa los apellidos sin números.</div>
            </div>

            <div class="col-md-6">
              <label for="edit_fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
              <input type="date" class="form-control" id="edit_fecha_nacimiento" name="fecha_nacimiento"
                     min="<?= $fechaNacimientoMinima ?>" max="<?= $fechaNacimientoMaxima ?>">
              <div class="invalid-feedback">La fecha debe estar entre hoy y la fecha de hace 100 años.</div>
            </div>

            <div class="col-md-6">
              <label for="edit_sexo" class="form-label">Sexo</label>
              <select class="form-select" id="edit_sexo" name="sexo">
                <option value="">Seleccionar</option>
                <option value="masculino">Masculino</option>
                <option value="femenino">Femenino</option>
                <option value="otro">Otro</option>
              </select>
            </div>

            <div class="col-12">
              <label for="edit_direccion" class="form-label">Dirección</label>
              <input type="text" class="form-control" id="edit_direccion" name="direccion" maxlength="200">
              <div class="invalid-feedback">La dirección no puede superar 200 caracteres.</div>
            </div>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>Guardar cambios
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<div class="modal fade" id="modalConfirmarEliminarPaciente" tabindex="-1" aria-labelledby="tituloConfirmarEliminarPaciente" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="tituloConfirmarEliminarPaciente">Eliminar paciente</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
      </div>
      <div class="modal-body">¿Confirmas que deseas eliminar este paciente? Esta acción no se puede deshacer.</div>
      <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-danger" id="confirmarEliminarPaciente">
          <i class="bi bi-trash me-1"></i>Eliminar
        </button>
      </div>
    </div>
  </div>
</div>

<script src="js/pacientes.js?v=<?= filemtime(__DIR__ . '/js/pacientes.js') ?>"></script>

</body>
</html>