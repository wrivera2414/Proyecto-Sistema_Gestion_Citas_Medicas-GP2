
    <?php
    require_once dirname(__DIR__) . '/views/sesion.php';
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>MediCitas | Panel de control</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

        <script src="js/tema.js?v=20261208-dashboard"></script>
        <link rel="stylesheet" href="css/estilos.css?v=20261208-dashboard">
    </head>

    <body>

    <div class="app-container">

        <?php require dirname(__DIR__) . '/views/sidebar.php'; ?>

        <main class="main-content">

            <!-- ENCABEZADO -->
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
                            style="cursor:pointer;">

                            <div class="profile-avatar">
                                <?= htmlspecialchars($iniciales, ENT_QUOTES, 'UTF-8') ?>
                            </div>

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

                            <li><a class="dropdown-item" href="menu.php">
                                <i class="bi bi-grid me-2"></i>Dashboard
                            </a></li>

                            <li><a class="dropdown-item" href="pacientes.php">
                                <i class="bi bi-people me-2"></i>Pacientes
                            </a></li>

                            <li><a class="dropdown-item" href="medicos.php">
                                <i class="bi bi-person-badge me-2"></i>Médicos
                            </a></li>

                            <li><a class="dropdown-item" href="especialidades.php">
                                <i class="bi bi-clipboard2-pulse me-2"></i>Especialidades
                            </a></li>

                            <li><a class="dropdown-item" href="consultas.php">
                                <i class="bi bi-clipboard2-heart me-2"></i>Consultas
                            </a></li>

                            <li><a class="dropdown-item" href="citas.php">
                                <i class="bi bi-calendar-check me-2"></i>Citas médicas
                            </a></li>

                            <li><a class="dropdown-item" href="facturacion.php">
                                <i class="bi bi-receipt me-2"></i>Facturación
                            </a></li>

                            <?php if ($rolUsuario === 'Administrador'): ?>
                                <li><a class="dropdown-item" href="usuarios.php">
                                    <i class="bi bi-person-gear me-2"></i>Gestión de usuarios
                                </a></li>
                            <?php endif; ?>

                            <li><hr class="dropdown-divider"></li>

                            <li>
                                <button type="button"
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

            <!-- BIENVENIDA -->
            <section class="welcome-section">
                <div>
                    <span class="welcome-tag">
                        PANEL · <?= htmlspecialchars($rolMayuscula, ENT_QUOTES, 'UTF-8') ?>
                    </span>

                    <h2>
                        Bienvenido, <?= htmlspecialchars($nombreUsuario, ENT_QUOTES, 'UTF-8') ?>
                    </h2>

                    <p>Administra las operaciones de tu clínica desde un solo lugar.</p>
                </div>

                <div class="welcome-icon">
                    <i class="bi bi-hospital"></i>
                </div>
            </section>

            <!-- FILTRO DEL DASHBOARD -->
            <section class="card shadow-sm border-0 mb-4">
                <form id="dashboard-filtro-form"
                    class="d-flex flex-wrap align-items-end justify-content-between gap-3">

                    <div>
                        <h6 class="mb-1">Resumen de actividad</h6>
                        <small class="text-secondary">
                            Consulta las métricas según la fecha seleccionada.
                        </small>
                    </div>

                    <div class="d-flex flex-wrap align-items-end gap-2">
                        <div>
                            <label for="dashboard-fecha" class="form-label mb-1">
                                Fecha de referencia
                            </label>
                            <input type="date"
                                id="dashboard-fecha"
                                name="fecha"
                                class="form-control"
                                value="<?= date('Y-m-d') ?>">
                        </div>

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel me-1"></i>
                            Aplicar filtro
                        </button>
                    </div>
                </form>
            </section>

            <!-- ALERTAS -->
            <div id="dashboard-alert" class="alert hidden" role="alert"></div>

            <!-- INDICADORES PRINCIPALES -->
            <section class="stats-grid">

                <article class="stat-card">
                    <div class="stat-icon blue">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                    <span>Citas del día</span>
                    <h3 id="kpi-citas-dia">—</h3>
                    <small id="kpi-fecha-ref">Cargando información...</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon green">
                        <i class="bi bi-people"></i>
                    </div>
                    <span>Total de pacientes</span>
                    <h3 id="kpi-total-pacientes">—</h3>
                    <small>Pacientes registrados</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon purple">
                        <i class="bi bi-person-badge"></i>
                    </div>
                    <span>Médicos registrados</span>
                    <h3 id="kpi-total-medicos">—</h3>
                    <small>Personal médico registrado</small>
                </article>

                <article class="stat-card">
                    <div class="stat-icon orange">
                        <i class="bi bi-currency-dollar"></i>
                    </div>
                    <span>Ingresos del mes</span>
                    <h3 id="kpi-ingresos-mes">—</h3>
                    <small>Pagos válidos del mes</small>
                </article>

            </section>

            <!-- ESTADO DE LAS CITAS -->
            <section class="row g-4 mt-1">

                <div class="col-12 col-lg-6">
                    <article class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="mb-1">Estado de las citas</h5>
                            <small class="text-secondary">
                                Distribución de citas por estado
                            </small>
                        </div>

                        <div class="card-body">
                            <div style="height:300px; position:relative;">
                                <canvas id="chart-citas-estado"></canvas>
                            </div>

                            <div class="mt-3 small text-secondary">
                                <span>Pendientes / Completadas:</span>
                                <strong id="kpi-pendientes-completadas">—</strong>
                                <br>
                                <span id="kpi-citas-detalle">
                                    Confirmadas: — · Canceladas: —
                                </span>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- CITAS POR ESPECIALIDAD -->
                <div class="col-12 col-lg-6">
                    <article class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="mb-1">Citas por especialidad</h5>
                            <small class="text-secondary">
                                Especialidades con mayor actividad
                            </small>
                        </div>

                        <div class="card-body">
                            <div style="height:300px; position:relative;">
                                <canvas id="chart-especialidades"></canvas>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- INGRESOS POR MÉTODO DE PAGO -->
                <div class="col-12 col-lg-6">
                    <article class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="mb-1">Ingresos por método de pago</h5>
                            <small class="text-secondary">
                                Distribución de los pagos registrados durante el mes
                            </small>
                        </div>

                        <div class="card-body">
                            <div style="height:300px; position:relative;">
                                <canvas id="chart-metodos-pago"></canvas>
                            </div>

                            <div class="table-responsive mt-3">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Método</th>
                                            <th class="text-end">Pagos</th>
                                            <th class="text-end">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="dashboard-metodos-body">
                                        <tr>
                                            <td colspan="3" class="text-center text-secondary">
                                                Cargando información...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- FACTURACIÓN -->
                <div class="col-12 col-lg-6">
                    <article class="card shadow-sm border-0 h-100">
                        <div class="card-header bg-transparent border-0">
                            <h5 class="mb-1">Resumen de facturación</h5>
                            <small class="text-secondary">
                                Facturas agrupadas por estado
                            </small>
                        </div>

                        <div class="card-body">
                            <div style="height:300px; position:relative;">
                                <canvas id="chart-facturacion"></canvas>
                            </div>

                            <div class="table-responsive mt-3">
                                <table class="table table-sm">
                                    <thead>
                                        <tr>
                                            <th>Estado</th>
                                            <th class="text-end">Facturas</th>
                                            <th class="text-end">Monto</th>
                                        </tr>
                                    </thead>
                                    <tbody id="dashboard-facturacion-body">
                                        <tr>
                                            <td colspan="3" class="text-center text-secondary">
                                                Cargando información...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </article>
                </div>

            </section>

            <!-- PRÓXIMAS CITAS -->
            <section class="appointments-section mt-4">

                <div class="section-heading">
                    <div>
                        <h5>Próximas citas</h5>
                        <p>Agenda médica y pacientes programados</p>
                    </div>

                    <a href="citas.php" class="btn-primary-custom text-decoration-none">
                        <i class="bi bi-calendar-plus"></i>
                        Ver citas
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table appointments-table">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>Médico</th>
                                <th>Fecha</th>
                                <th>Hora</th>
                                <th>Estado</th>
                            </tr>
                        </thead>

                        <tbody id="dashboard-proximas-citas">
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">
                                    La agenda se mostrará cuando se habilite la consulta de próximas citas.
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

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script src="js/api.js?v=20261208-dashboard"></script>
    <script src="js/dashboard.js?v=20261208-dashboard"></script>

    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const botonesLogout = document.querySelectorAll('.btn-cerrar-sesion');

        botonesLogout.forEach((btn) => {
            btn.addEventListener('click', async () => {
                btn.disabled = true;

                try {
                    const resp = await fetch('logout.php', { method: 'POST' });
                    const data = await resp.json().catch(() => ({}));

                    if (resp.ok && !data.error) {
                        window.location.href = 'login.php';
                    } else {
                        alert(data.mensaje || 'No se pudo cerrar la sesión.');
                        btn.disabled = false;
                    }
                } catch (err) {
                    alert('Error de conexión al intentar cerrar la sesión.');
                    btn.disabled = false;
                }
            });
        });
    });
    </script>

    </body>
    </html>
