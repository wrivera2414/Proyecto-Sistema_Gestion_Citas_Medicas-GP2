<?php
require_once dirname(__DIR__) . '/views/sesion.php';
require_once dirname(__DIR__) . '/models/CitaModel.php';
if (!in_array($rolUsuario, CitaModel::ROLES_AGENDA, true)) {
    http_response_code(403);
    exit('Tu rol no permite gestionar citas.');
}
$_SESSION['csrf_citas'] ??= bin2hex(random_bytes(32));
$tokenCitas = $_SESSION['csrf_citas'];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Gestión de citas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261207-electric">

    <style>
        .appointment-summary {
            border: 1px solid #e8edf3;
            background: white;
            border-radius: 12px;
            padding: 18px;
            height: 100%;
        }

        .appointment-summary .summary-icon {
            width: 42px;
            height: 42px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .appointment-summary small {
            color: #8290a3;
        }

        .appointment-summary h4 {
            margin: 5px 0 0;
            color: #243b53;
            font-weight: 750;
        }

        .appointment-summary.blue .summary-icon {
            background: #e8f3ff;
            color: #2878bd;
        }

        .appointment-summary.yellow .summary-icon {
            background: #fff5df;
            color: #c58a1d;
        }

        .appointment-summary.green .summary-icon {
            background: #e6f7ef;
            color: #21965d;
        }

        .appointment-summary.red .summary-icon {
            background: #ffeded;
            color: #d14b4b;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-pendiente {
            background: #fff3cd;
            color: #856404;
        }

        .status-confirmada {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-cancelada {
            background: #f8d7da;
            color: #842029;
        }

        .status-atendida {
            background: #cfe2ff;
            color: #084298;
        }

        .empty-state {
            text-align: center;
            padding: 40px 15px;
            color: #8492a5;
        }

        .empty-state i {
            font-size: 38px;
        }
    </style>
</head>

<body>

<div class="app-container">

    <?php require dirname(__DIR__) . '/views/sidebar.php'; ?>

    <!-- CONTENIDO -->

    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Gestión de citas médicas</h5>
                <p>Organiza y administra las citas de los pacientes</p>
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
                    <h5>Agenda de citas</h5>
                    <p>Programa, consulta y administra las citas médicas</p>
                </div>

                <button
                    type="button"
                    class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalCita"
                    onclick="nuevaCita()">

                    <i class="bi bi-plus-lg"></i>
                    Nueva cita

                </button>

            </div>

            <!-- INDICADORES -->

            <div class="row g-3 mb-4">

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary blue">
                        <div class="summary-icon">
                            <i class="bi bi-calendar-week"></i>
                        </div>
                        <small>Total de citas</small>
                        <h4 id="totalCitas">0</h4>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary yellow">
                        <div class="summary-icon">
                            <i class="bi bi-clock-history"></i>
                        </div>
                        <small>Pendientes</small>
                        <h4 id="citasPendientes">0</h4>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary green">
                        <div class="summary-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                        <small>Confirmadas</small>
                        <h4 id="citasConfirmadas">0</h4>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="appointment-summary red">
                        <div class="summary-icon">
                            <i class="bi bi-x-circle"></i>
                        </div>
                        <small>Canceladas</small>
                        <h4 id="citasCanceladas">0</h4>
                    </div>
                </div>

            </div>

            <!-- FILTROS -->

            <div class="row g-3 mb-4">

                <div class="col-md-4">

                    <label for="buscarCita" class="form-label">
                        Buscar cita
                    </label>

                    <input
                        type="search"
                        id="buscarCita"
                        class="form-control"
                        maxlength="100" placeholder="Buscar por paciente, médico o ID de cita">

                </div>

                <div class="col-md-4">

                    <label for="filtroEstado" class="form-label">
                        Estado
                    </label>

                    <select id="filtroEstado" class="form-select">
                        <option value="">Todos los estados</option>
                        <option value="Pendiente">Pendiente</option>
                        <option value="Confirmada">Confirmada</option>
                        <option value="Cancelada">Cancelada</option>
                        <option value="Atendida">Atendida</option>
                    </select>

                </div>

                <div class="col-md-4">

                    <label for="filtroFecha" class="form-label">
                        Fecha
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
                            <th>ID</th>
                            <th>PACIENTE</th>
                            <th>MÉDICO</th>
                            <th>FECHA</th>
                            <th>HORARIO</th>
                            <th>MOTIVO</th>
                            <th>ESTADO</th>
                            <th>ACCIONES</th>
                        </tr>
                    </thead>

                    <tbody id="tablaCitas">

                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-calendar2-week"></i>
                                    <p class="mt-2 mb-0">
                                        Cargando citas…
                                    </p>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <p id="mensajeAgenda" class="text-danger" role="status"></p>
            <nav class="d-flex align-items-center gap-2" aria-label="Páginas de citas">
                <button id="citasAnterior" class="btn btn-sm btn-outline-secondary" type="button" disabled>Anterior</button>
                <span id="paginaCitas" aria-live="polite"></span>
                <button id="citasSiguiente" class="btn btn-sm btn-outline-secondary" type="button" disabled>Siguiente</button>
            </nav>

        </section>

        <footer class="footer">
            MediCitas © 2026 · Sistema de gestión de citas médicas
        </footer>

    </main>

</div>

<!-- MODAL DE CITAS -->

<div class="modal fade" id="modalCita" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <div>
                    <h5 class="modal-title" id="tituloModalCita">
                        Registrar nueva cita
                    </h5>

                    <small class="text-muted">
                        Completa los datos de la cita médica
                    </small>
                </div>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Cerrar">
                </button>

            </div>

            <form id="formCita" data-csrf="<?= htmlspecialchars($tokenCitas, ENT_QUOTES, 'UTF-8') ?>">

                <div class="modal-body">

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="idPaciente" class="form-label">
                                ID del paciente *
                            </label>

                            <input
                                type="number"
                                id="idPaciente"
                                class="form-control"
                                min="1"
                                required
                                placeholder="ID del paciente">

                        </div>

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
                                placeholder="ID del médico">

                        </div>

                        <div class="col-md-6">

                            <label for="fechaCita" class="form-label">
                                Fecha de la cita *
                            </label>

                            <input
                                type="date"
                                id="fechaCita"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-3">

                            <label for="horaInicio" class="form-label">
                                Hora de inicio *
                            </label>

                            <input
                                type="time"
                                id="horaInicio" step="1"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-md-3">

                            <label for="horaFin" class="form-label">
                                Hora de finalización *
                            </label>

                            <input
                                type="time"
                                id="horaFin" step="1"
                                class="form-control"
                                required>

                        </div>

                        <div class="col-12">

                            <label for="motivo" class="form-label">
                                Motivo de la cita
                            </label>

                            <textarea
                                id="motivo"
                                class="form-control"
                                rows="3"
                                maxlength="200"
                                placeholder="Describe el motivo de la cita"></textarea>

                        </div>

                        <div class="col-md-6">

                            <label for="estadoCita" class="form-label">
                                Estado *
                            </label>

                            <select id="estadoCita" class="form-select" required>
                                <option value="Pendiente">Pendiente</option>
                                <option value="Confirmada">Confirmada</option>
                                <option value="Cancelada">Cancelada</option>
                                <option value="Atendida">Atendida</option>
                            </select>

                        </div>

                    </div>

                </div>

                <p id="errorCita" class="text-danger px-3 mb-0" role="alert"></p>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg"></i>
                        Guardar cita
                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script src="js/sesion.js" defer></script>
<script src="js/citas.js" defer></script>

</body>
</html>
