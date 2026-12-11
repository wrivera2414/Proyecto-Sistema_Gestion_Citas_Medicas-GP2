<?php
require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/views/sesion.php';
require_once dirname(__DIR__) . '/models/DashboardModel.php';
require_once dirname(__DIR__) . '/models/CitaModel.php';

$fechaDashboard = date('Y-m-d');
$fechaInicioMesDashboard = (new DateTimeImmutable($fechaDashboard))->modify('first day of this month')->format('Y-m-d');
$fechaFinMesDashboard = (new DateTimeImmutable($fechaDashboard))->modify('last day of this month')->format('Y-m-d');
$fechaFinProximaSemanaDashboard = (new DateTimeImmutable($fechaDashboard))->modify('+6 days')->format('Y-m-d');
$dashboardError = null;
$dashboardMetricas = null;
$dashboardResumenCitas = null;
$dashboardResumenEstadosMes = null;
$citasDashboard = [];
$citasPorEspecialidadDashboard = [];
$citasPorDiaDashboard = [];
$dashboardEsAdministrador = $rolCodigo === 'Administrador';

if (!in_array($rolCodigo, ['Administrador', 'Recepcionista', 'Medico'], true)) {
    $dashboardError = 'No tienes permiso para consultar los datos del dashboard.';
} else {
    try {
        $pdo = Database::getConnection();
        $dashboardModel = new DashboardModel($pdo);
        $idMedico = null;

        if ($rolCodigo === 'Medico') {
            $idMedico = (new CitaModel($pdo))->idMedicoPorUsuario((int) $usuarioId);
            if ($idMedico === null) {
                $dashboardError = 'No tienes un perfil médico asignado.';
            }
        }

        if ($dashboardError === null) {
            $dashboardResumenCitas = $dashboardModel->obtenerCitasPendientesVsCompletadas(
                $fechaDashboard,
                $fechaDashboard,
                $idMedico
            );
            $dashboardResumenEstadosMes = $dashboardModel->obtenerCitasPendientesVsCompletadas(
                $fechaInicioMesDashboard,
                $fechaFinMesDashboard,
                $idMedico
            );
            $citasDashboard = $dashboardModel->obtenerCitasDelDia($fechaDashboard, $idMedico);
            $citasPorEspecialidadDashboard = $dashboardModel->obtenerCitasPorEspecialidad(
                $fechaInicioMesDashboard,
                $fechaFinMesDashboard,
                $idMedico
            );
            $citasPorDiaDashboard = $dashboardModel->obtenerCitasPorDia(
                $fechaDashboard,
                $fechaFinProximaSemanaDashboard,
                $idMedico
            );
            if ($dashboardEsAdministrador) {
                $dashboardMetricas = $dashboardModel->obtenerMetricasClave($fechaDashboard);
            }
        }
    } catch (Throwable $error) {
        error_log('No se pudieron cargar los datos del dashboard: ' . $error->getMessage());
        $dashboardError = 'No se pudieron cargar los datos del dashboard. Inténtalo nuevamente más tarde.';
    }
}

if ($dashboardError !== null && $dashboardEsAdministrador) {
    $indicadoresDashboard = [
        ['Citas de hoy', '—', 'Programadas para hoy', 'blue', 'bi-calendar-check'],
        ['Pacientes', '—', 'Registros del sistema', 'green', 'bi-people'],
        ['Médicos', '—', 'Directorio médico', 'purple', 'bi-person-badge'],
        ['Ingresos del mes', '—', 'Pagos recibidos', 'orange', 'bi-currency-dollar'],
    ];
} elseif ($dashboardError !== null) {
    $prefijoCitas = $rolCodigo === 'Medico' ? 'Mis citas' : 'Citas';
    $indicadoresDashboard = [
        [$prefijoCitas . ' de hoy', '—', 'No disponible', 'blue', 'bi-calendar-check'],
        ['Pendientes hoy', '—', 'No disponible', 'orange', 'bi-hourglass-split'],
        ['Confirmadas hoy', '—', 'No disponible', 'purple', 'bi-calendar2-check'],
        ['Atendidas hoy', '—', 'No disponible', 'green', 'bi-clipboard2-check'],
    ];
} elseif ($dashboardEsAdministrador) {
    $indicadoresDashboard = [
        ['Citas de hoy', number_format((int) $dashboardMetricas['citas_del_dia']), 'Programadas para hoy', 'blue', 'bi-calendar-check'],
        ['Total pacientes', number_format((int) $dashboardMetricas['total_pacientes']), 'Registros del sistema', 'green', 'bi-people'],
        ['Médicos registrados', number_format((int) $dashboardMetricas['total_medicos']), 'Directorio médico', 'purple', 'bi-person-badge'],
        ['Ingresos del mes', 'L. ' . number_format((float) $dashboardMetricas['ingresos_del_mes'], 2, '.', ','), 'Pagos recibidos este mes', 'orange', 'bi-currency-dollar'],
    ];
} else {
    $prefijoCitas = $rolCodigo === 'Medico' ? 'Mis citas' : 'Citas';
    $indicadoresDashboard = [
        [$prefijoCitas . ' de hoy', number_format((int) $dashboardResumenCitas['total']), 'Agenda accesible para tu rol', 'blue', 'bi-calendar-check'],
        ['Pendientes hoy', number_format((int) $dashboardResumenCitas['pendientes']), 'Por atender', 'orange', 'bi-hourglass-split'],
        ['Confirmadas hoy', number_format((int) $dashboardResumenCitas['confirmadas']), 'Listas para atención', 'purple', 'bi-calendar2-check'],
        ['Atendidas hoy', number_format((int) $dashboardResumenCitas['completadas']), 'Atenciones finalizadas', 'green', 'bi-clipboard2-check'],
    ];
}

$conteosCitasPorFecha = [];
foreach ($citasPorDiaDashboard as $fila) {
    $conteosCitasPorFecha[(string) $fila['fecha']] = (int) $fila['total'];
}

$etiquetasDias = [];
$valoresDias = [];
$fechaBaseDashboard = new DateTimeImmutable($fechaDashboard);
for ($diasAdelante = 0; $diasAdelante < 7; $diasAdelante++) {
    $fechaDia = $fechaBaseDashboard->modify("+{$diasAdelante} days");
    $fechaClave = $fechaDia->format('Y-m-d');
    $etiquetasDias[] = $fechaDia->format('d/m');
    $valoresDias[] = $conteosCitasPorFecha[$fechaClave] ?? 0;
}

$datosGraficosDashboard = [
    'disponible' => $dashboardError === null,
    'estados' => [
        'labels' => ['Pendientes', 'Confirmadas', 'Atendidas', 'Canceladas'],
        'values' => [
            (int) ($dashboardResumenEstadosMes['pendientes'] ?? 0),
            (int) ($dashboardResumenEstadosMes['confirmadas'] ?? 0),
            (int) ($dashboardResumenEstadosMes['completadas'] ?? 0),
            (int) ($dashboardResumenEstadosMes['canceladas'] ?? 0),
        ],
    ],
    'especialidades' => [
        'labels' => array_map(
            static fn(array $fila): string => (string) $fila['especialidad'],
            $citasPorEspecialidadDashboard
        ),
        'values' => array_map(
            static fn(array $fila): int => (int) $fila['total_citas'],
            $citasPorEspecialidadDashboard
        ),
    ],
    'dias' => [
        'labels' => $etiquetasDias,
        'values' => $valoresDias,
    ],
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
    <title>MediCitas | Panel de control</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261210-dashboard-charts">
</head>
<body>

<div class="app-container">

    <?php require dirname(__DIR__) . '/views/sidebar.php'; ?>
    
    <main class="main-content">

        <header class="topbar">

            <div>
                <h5>Panel de control</h5>
                <p>Resumen general de la clínica</p>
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

    <li class="px-3 py-2">
        <strong><?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></strong>
        <br>
        <small class="text-secondary">
            <?= htmlspecialchars($rolUsuario, ENT_QUOTES, 'UTF-8') ?>
        </small>
    </li>

    <?php if ($correoUsuario !== ''): ?>
        <li>
            <span class="dropdown-item-text small text-secondary">
                <?= htmlspecialchars($correoUsuario, ENT_QUOTES, 'UTF-8') ?>
            </span>
        </li>
    <?php endif; ?>

    <li><hr class="dropdown-divider"></li>

    <li>
        <a class="dropdown-item" href="menu.php">
            <i class="bi bi-grid me-2"></i> Dashboard
        </a>
    </li>

    <?php if (in_array($rolCodigo, ['Administrador', 'Recepcionista'], true)): ?>
        <li>
            <a class="dropdown-item" href="pacientes.php">
                <i class="bi bi-people me-2"></i> Pacientes
            </a>
        </li>
    <?php endif; ?>

    <?php if ($rolCodigo === 'Administrador'): ?>
        <li>
            <a class="dropdown-item" href="medicos.php">
                <i class="bi bi-person-badge me-2"></i> Médicos
            </a>
        </li>

        <li>
            <a class="dropdown-item" href="especialidades.php">
                <i class="bi bi-clipboard2-pulse me-2"></i> Especialidades
            </a>
        </li>
    <?php endif; ?>

    <?php if (in_array($rolCodigo, ['Administrador', 'Medico'], true)): ?>
        <li>
            <a class="dropdown-item" href="horarios.php">
                <i class="bi bi-clock-history me-2"></i> Horarios médicos
            </a>
        </li>
    <?php endif; ?>

    <?php if (in_array($rolCodigo, ['Administrador', 'Medico'], true)): ?>
        <li>
            <a class="dropdown-item" href="consultas.php">
                <i class="bi bi-clipboard2-heart me-2"></i> Consultas
            </a>
        </li>
    <?php endif; ?>

    <?php if (in_array($rolCodigo, ['Administrador', 'Recepcionista', 'Medico'], true)): ?>
        <li>
            <a class="dropdown-item" href="citas.php">
                <i class="bi bi-calendar-check me-2"></i> Citas médicas
            </a>
        </li>
    <?php endif; ?>

    <?php if ($rolCodigo === 'Administrador'): ?>
        <li>
            <a class="dropdown-item" href="facturacion.php">
                <i class="bi bi-receipt me-2"></i> Facturación
            </a>
        </li>
    <?php endif; ?>

    <?php if ($rolCodigo === 'Administrador'): ?>
        <li>
            <a class="dropdown-item" href="usuarios.php">
                <i class="bi bi-person-gear me-2"></i> Gestión de usuarios
            </a>
        </li>
    <?php endif; ?>

    <li><hr class="dropdown-divider"></li>

    <li>
        <button
            type="button"
            class="dropdown-item d-flex align-items-center gap-2"
            id="btnCambiarTema"
            aria-pressed="false">
            <i class="bi bi-moon-stars me-2" id="iconoTema"></i>
            <span id="textoTema">Activar tema oscuro</span>
        </button>
    </li>

    <li><hr class="dropdown-divider"></li>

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

        <section class="welcome-section">

            <div>
                <span class="welcome-tag">PANEL · <?= htmlspecialchars($rolMayuscula, ENT_QUOTES, 'UTF-8') ?></span>
                <h2>Bienvenido, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?></h2>
                <p>Administra las operaciones de tu clínica desde un solo lugar.</p>
            </div>

            <div class="welcome-icon">
                <i class="bi bi-hospital"></i>
            </div>

        </section>

        <?php if ($dashboardError !== null): ?>
            <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($dashboardError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <section class="stats-grid">
            <?php foreach ($indicadoresDashboard as [$etiqueta, $valor, $detalle, $color, $icono]): ?>
                <article class="stat-card">
                    <div class="stat-icon <?= htmlspecialchars($color, ENT_QUOTES, 'UTF-8') ?>">
                        <i class="bi <?= htmlspecialchars($icono, ENT_QUOTES, 'UTF-8') ?>"></i>
                    </div>
                    <span><?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?></span>
                    <h3><?= htmlspecialchars($valor, ENT_QUOTES, 'UTF-8') ?></h3>
                    <small><?= htmlspecialchars($detalle, ENT_QUOTES, 'UTF-8') ?></small>
                </article>
            <?php endforeach; ?>
        </section>

        <div id="dashboard-chart-error" class="alert alert-danger d-none" role="alert"></div>

        <section class="dashboard-chart-grid" aria-label="Gráficos del dashboard">
            <article class="dashboard-chart-card">
                <h5>Citas por estado este mes</h5>
                <p>Distribución de las citas programadas durante el mes actual.</p>
                <div class="dashboard-chart-canvas">
                    <canvas id="graficoCitasEstado" role="img" aria-label="Gráfico de citas por estado"></canvas>
                </div>
            </article>

            <article class="dashboard-chart-card">
                <h5>Citas por especialidad</h5>
                <p>Actividad del mes actual, incluidas las próximas citas.</p>
                <div class="dashboard-chart-canvas">
                    <canvas id="graficoCitasEspecialidad" role="img" aria-label="Gráfico de citas por especialidad"></canvas>
                </div>
            </article>

            <article class="dashboard-chart-card">
                <h5>Citas de los próximos 7 días</h5>
                <p>Volumen diario de citas programadas desde hoy.</p>
                <div class="dashboard-chart-canvas">
                    <canvas id="graficoCitasPorDia" role="img" aria-label="Gráfico de citas por día"></canvas>
                </div>
            </article>
        </section>

        <section class="appointments-section">

            <div class="section-heading">
                <div>
                    <h5>Agenda del día</h5>
                    <p>Citas registradas para <?= htmlspecialchars(date('d/m/Y', strtotime($fechaDashboard)), ENT_QUOTES, 'UTF-8') ?></p>
                </div>

            </div>

            <div class="table-responsive">

                <table class="table appointments-table">

                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Médico</th>
                            <th>Hora</th>
                            <th>Especialidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php if ($dashboardError !== null): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-danger">
                                    No se pudo cargar la agenda.
                                </td>
                            </tr>
                        <?php elseif ($citasDashboard === []): ?>
                            <tr>
                                <td colspan="5" class="text-center py-4 text-secondary">
                                    No hay citas registradas para hoy.
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($citasDashboard as $cita): ?>
                                <?php
                                $horaOriginal = (string) $cita['hora'];
                                $horaParaFormato = strlen($horaOriginal) === 5
                                    ? $horaOriginal . ':00'
                                    : substr($horaOriginal, 0, 8);
                                $horaCita = DateTimeImmutable::createFromFormat('!H:i:s', $horaParaFormato);
                                $horaMostrar = $horaCita ? $horaCita->format('h:i A') : substr($horaOriginal, 0, 5);
                                $claseEstado = match ($cita['estado']) {
                                    'Confirmada' => 'confirmed',
                                    'Pendiente' => 'pending',
                                    'Atendida' => 'completed',
                                    'Cancelada' => 'cancelled',
                                    default => '',
                                };
                                ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars((string) $cita['paciente'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td><?= htmlspecialchars((string) $cita['medico'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($horaMostrar, ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars((string) $cita['especialidad'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <span class="status <?= htmlspecialchars($claseEstado, ENT_QUOTES, 'UTF-8') ?>">
                                            <?= htmlspecialchars((string) $cita['estado'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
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

<script id="dashboard-chart-data" type="application/json"><?= json_encode(
    $datosGraficosDashboard,
    JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_THROW_ON_ERROR
) ?></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const dataElement = document.getElementById('dashboard-chart-data');
    const errorElement = document.getElementById('dashboard-chart-error');

    function mostrarErrorGraficos(message) {
        errorElement.textContent = message;
        errorElement.classList.remove('d-none');
    }

    function mostrarSinDatos(canvasId, message) {
        const canvas = document.getElementById(canvasId);
        const texto = document.createElement('p');
        texto.className = 'dashboard-chart-empty';
        texto.textContent = message;
        canvas.replaceWith(texto);
    }

    try {
        const data = JSON.parse(dataElement.textContent);
        if (!data.disponible) {
            mostrarErrorGraficos('No se pudieron cargar los datos de los gráficos.');
            return;
        }
        if (typeof Chart === 'undefined') {
            mostrarErrorGraficos('No se pudo cargar Chart.js. Verifica tu conexión e inténtalo nuevamente.');
            return;
        }

        const temaOscuro = document.documentElement.getAttribute('data-bs-theme') === 'dark';
        const colorTexto = temaOscuro ? '#d2e7fa' : '#566575';
        const colorCuadricula = temaOscuro ? 'rgba(116, 160, 212, 0.18)' : '#e7edf2';
        const sumaEstados = data.estados.values.reduce((total, valor) => total + Number(valor || 0), 0);
        const sumaDias = data.dias.values.reduce((total, valor) => total + Number(valor || 0), 0);

        if (sumaEstados > 0) {
            new Chart(document.getElementById('graficoCitasEstado'), {
                type: 'doughnut',
                data: {
                    labels: data.estados.labels,
                    datasets: [{
                        data: data.estados.values,
                        backgroundColor: ['#d99127', '#3979d5', '#159b70', '#d9534f'],
                        borderWidth: 0,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {color: colorTexto, padding: 18},
                        },
                    },
                },
            });
        } else {
            mostrarSinDatos('graficoCitasEstado', 'No hay citas registradas este mes.');
        }

        if (data.especialidades.labels.length > 0) {
            new Chart(document.getElementById('graficoCitasEspecialidad'), {
                type: 'bar',
                data: {
                    labels: data.especialidades.labels,
                    datasets: [{
                        label: 'Citas',
                        data: data.especialidades.values,
                        backgroundColor: '#168b98',
                        borderRadius: 6,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {legend: {display: false}},
                    scales: {
                        x: {ticks: {color: colorTexto}, grid: {display: false}},
                        y: {
                            beginAtZero: true,
                            ticks: {color: colorTexto, precision: 0},
                            grid: {color: colorCuadricula},
                        },
                    },
                },
            });
        } else {
            mostrarSinDatos('graficoCitasEspecialidad', 'No hay citas por especialidad este mes.');
        }

        if (sumaDias > 0) {
            new Chart(document.getElementById('graficoCitasPorDia'), {
                type: 'line',
                data: {
                    labels: data.dias.labels,
                    datasets: [{
                        label: 'Citas',
                        data: data.dias.values,
                        borderColor: '#3979d5',
                        backgroundColor: 'rgba(57, 121, 213, 0.14)',
                        pointBackgroundColor: '#3979d5',
                        pointRadius: 3,
                        tension: 0.35,
                        fill: true,
                    }],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {color: colorTexto},
                        },
                    },
                    scales: {
                        x: {ticks: {color: colorTexto}, grid: {display: false}},
                        y: {
                            beginAtZero: true,
                            ticks: {color: colorTexto, precision: 0},
                            grid: {color: colorCuadricula},
                        },
                    },
                },
            });
        } else {
            mostrarSinDatos('graficoCitasPorDia', 'No hay citas programadas para los próximos 7 días.');
        }
    } catch (error) {
        console.error('No se pudieron inicializar los gráficos del dashboard.', error);
        mostrarErrorGraficos('No se pudieron mostrar los gráficos del dashboard.');
    }
});
</script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const botonesLogout = document.querySelectorAll('.btn-cerrar-sesion');
    const urlLogout = 'logout.php';
    const urlLogin  = 'login.php';       // Cambia este nombre si tu pantalla de login se llama distinto (ej. index.php)

    botonesLogout.forEach((btn) => {
        btn.addEventListener('click', async () => {
            btn.disabled = true;
            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const resp = await fetch(urlLogout, {
                    method: 'POST',
                    headers: { 'X-CSRF-Token': csrfToken }
                });
                const data = await resp.json().catch(() => ({}));

                if (resp.ok && !data.error) {
                    window.location.href = urlLogin;
                } else {
                    alert(data.mensaje || 'No se pudo cerrar la sesión.');
                    btn.disabled = false;
                }
            } catch (err) {
                alert('Error de conexión al intentar cerrar sesión.');
                btn.disabled = false;
            }
        });
    });
});
</script>
</body>
</html>