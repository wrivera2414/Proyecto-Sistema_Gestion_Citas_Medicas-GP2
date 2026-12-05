<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';

// -----------------------------------------------------------------------------
// Enrutamiento de endpoints API a través del controlador frontal
// -----------------------------------------------------------------------------
if (isset($_GET['api'])) {
    $api = strtolower(trim((string) $_GET['api']));

    switch ($api) {

        case 'citas':

         /*
             * Misael Escaño - API de citas
             *
             * Este bloque se ejecuta cuando la URL incluye ?api=citas.
             * require_once carga el archivo donde está definida la clase
             * CitaController. Luego, new CitaController() crea el controlador
             * y handleRequest() le entrega la solicitud para que la procese.
             *
             * Si la solicitud es GET, el controlador consulta si el médico
             * tiene otra cita que se cruce con el horario solicitado.
             * Si es POST, valida los datos y guarda la cita si no hay cruce.
             * En ambos casos, el controlador devuelve la respuesta en JSON.
             */
            require_once BASE_PATH . '/controllers/CitaController.php';
            (new CitaController())->handleRequest();

        case 'dashboard':
            require_once BASE_PATH . '/controllers/DashboardController.php';
            (new DashboardController())->handleRequest();
            break;

        case 'facturacion':
            require_once BASE_PATH . '/controllers/FacturacionController.php';
            (new FacturacionController())->handleRequest();
            break;

        default:
            apiError('Recurso API no encontrado.', 404);
    }
}

// -----------------------------------------------------------------------------
// Enrutamiento de vistas web
// -----------------------------------------------------------------------------
$vista = strtolower(trim((string) ($_GET['vista'] ?? 'dashboard')));
$vistasDisponibles = [
    'dashboard' => [
        'titulo' => 'Dashboard de Métricas',
        'subtitulo' => 'Resumen diario, ingresos mensuales y estado de citas',
    ],
    'facturacion' => [
        'titulo' => 'Facturación y Pagos',
        'subtitulo' => 'Generación de facturas, registro de pagos e historial por paciente',
    ],
];

if (!array_key_exists($vista, $vistasDisponibles)) {
    $vista = 'dashboard';
}

$metaVista = $vistasDisponibles[$vista];
$hoy = date('Y-m-d');
$anioActual = date('Y');
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($metaVista['titulo'] . ' - ' . APP_NAME, ENT_QUOTES, 'UTF-8'); ?></title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>
    <div class="app-layout">
        <aside class="sidebar">
            <div class="sidebar-brand">
                <h1>SICA Médica</h1>
                <p>Gestión de Citas y Facturación</p>
            </div>
            <nav class="sidebar-nav" aria-label="Navegación del sistema">
                <a href="index.php?vista=dashboard" class="nav-item <?php echo $vista === 'dashboard' ? 'active' : ''; ?>">
                    Dashboard
                </a>
                <a href="index.php?vista=facturacion" class="nav-item <?php echo $vista === 'facturacion' ? 'active' : ''; ?>">
                    Facturación y Pagos
                </a>
                <a href="../citas.php" class="nav-item">
                    Citas
                </a>
            </nav>
            <div class="sidebar-footer">
                &copy; <?php echo $anioActual; ?> <?php echo htmlspecialchars(APP_NAME, ENT_QUOTES, 'UTF-8'); ?>
            </div>
        </aside>

        <div class="main-content">
            <header class="topbar">
                <div>
                    <h2 class="topbar-title"><?php echo htmlspecialchars($metaVista['titulo'], ENT_QUOTES, 'UTF-8'); ?></h2>
                    <p class="topbar-subtitle"><?php echo htmlspecialchars($metaVista['subtitulo'], ENT_QUOTES, 'UTF-8'); ?></p>
                </div>
                <?php if ($vista === 'dashboard'): ?>
                    <form id="dashboard-filtro-form" class="toolbar">
                        <div class="form-group">
                            <label for="dashboard-fecha">Fecha de referencia</label>
                            <input type="date" id="dashboard-fecha" name="fecha" value="<?php echo $hoy; ?>">
                        </div>
                        <button type="submit" class="btn btn-primary">Actualizar</button>
                    </form>
                <?php endif; ?>
            </header>

            <main class="page-body">
                <?php if ($vista === 'dashboard'): ?>
                    <div id="dashboard-alert" class="alert hidden" role="alert"></div>

                    <section class="kpi-grid">
                        <article class="kpi-card">
                            <div class="kpi-label">Citas del día</div>
                            <div class="kpi-value" id="kpi-citas-dia">-</div>
                            <div class="kpi-meta" id="kpi-fecha-ref">Fecha: <?php echo $hoy; ?></div>
                        </article>
                        <article class="kpi-card">
                            <div class="kpi-label">Ingresos del mes</div>
                            <div class="kpi-value" id="kpi-ingresos-mes">-</div>
                            <div class="kpi-meta">Pagos válidos (sin anuladas)</div>
                        </article>
                        <article class="kpi-card">
                            <div class="kpi-label">Pendientes / Completadas</div>
                            <div class="kpi-value" id="kpi-pendientes-completadas">-</div>
                            <div class="kpi-meta" id="kpi-citas-detalle">Confirmadas: - · Canceladas: -</div>
                        </article>
                        <article class="kpi-card">
                            <div class="kpi-label">Pacientes / Médicos</div>
                            <div class="kpi-value" id="kpi-pacientes-medicos">-</div>
                            <div class="kpi-meta">Registros activos en el sistema</div>
                        </article>
                    </section>

                    <section class="grid-2">
                        <article class="card">
                            <div class="card-header">
                                <h3 class="card-title">Citas por especialidad</h3>
                            </div>
                            <div id="dashboard-especialidades" class="progress-list">
                                <p class="empty-state">Cargando métricas...</p>
                            </div>
                        </article>

                        <article class="card">
                            <div class="card-header">
                                <h3 class="card-title">Ingresos del mes por método de pago</h3>
                            </div>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Método</th>
                                            <th class="text-right">Pagos</th>
                                            <th class="text-right">Total</th>
                                        </tr>
                                    </thead>
                                    <tbody id="dashboard-metodos-body">
                                        <tr>
                                            <td colspan="3" class="empty-state">Cargando...</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>

                    <section class="card">
                        <div class="card-header">
                            <h3 class="card-title">Resumen de facturación por estado</h3>
                        </div>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Estado</th>
                                        <th class="text-right">Facturas</th>
                                        <th class="text-right">Monto total</th>
                                    </tr>
                                </thead>
                                <tbody id="dashboard-facturacion-body">
                                    <tr>
                                        <td colspan="3" class="empty-state">Cargando...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>
                <?php else: ?>
                    <div id="facturacion-alert" class="alert hidden" role="alert"></div>

                    <section class="grid-2">
                        <article class="card">
                            <div class="card-header">
                                <h3 class="card-title">Generar factura</h3>
                            </div>
                            <form id="form-nueva-factura" class="form-grid">
                                <div class="form-group">
                                    <label for="factura-id-cita">ID de Cita</label>
                                    <input type="number" id="factura-id-cita" name="id_cita" min="1" required>
                                </div>
                                <div class="form-group">
                                    <label for="factura-total">Total</label>
                                    <input type="number" id="factura-total" name="total" min="0" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label for="factura-fecha">Fecha</label>
                                    <input type="date" id="factura-fecha" name="fecha_factura" value="<?php echo $hoy; ?>">
                                </div>
                                <div class="form-group">
                                    <label for="factura-estado">Estado</label>
                                    <select id="factura-estado" name="estado">
                                        <option value="Pendiente">Pendiente</option>
                                        <option value="Pagada">Pagada</option>
                                        <option value="Anulada">Anulada</option>
                                    </select>
                                </div>
                                <div class="form-group" style="justify-content: flex-end;">
                                    <button type="submit" class="btn btn-primary">Generar factura</button>
                                </div>
                            </form>
                        </article>

                        <article class="card">
                            <div class="card-header">
                                <h3 class="card-title">Registrar pago</h3>
                            </div>
                            <form id="form-registrar-pago" class="form-grid">
                                <div class="form-group">
                                    <label for="pago-id-factura">ID de Factura</label>
                                    <input type="number" id="pago-id-factura" name="id_factura" min="1" required>
                                </div>
                                <div class="form-group">
                                    <label for="pago-monto">Monto</label>
                                    <input type="number" id="pago-monto" name="monto" min="0.01" step="0.01" required>
                                </div>
                                <div class="form-group">
                                    <label for="pago-metodo">Método de pago</label>
                                    <select id="pago-metodo" name="metodo_pago" required>
                                        <option value="Efectivo">Efectivo</option>
                                        <option value="Tarjeta">Tarjeta</option>
                                        <option value="Transferencia">Transferencia</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="pago-fecha">Fecha de pago</label>
                                    <input type="date" id="pago-fecha" name="fecha_pago" value="<?php echo $hoy; ?>">
                                </div>
                                <div class="form-group" style="justify-content: flex-end;">
                                    <button type="submit" class="btn btn-primary">Registrar pago</button>
                                </div>
                            </form>
                        </article>
                    </section>

                    <section class="card">
                        <div class="card-header">
                            <h3 class="card-title">Listado de facturas</h3>
                            <div class="toolbar">
                                <select id="filtro-estado-factura" aria-label="Filtrar por estado">
                                    <option value="">Todos los estados</option>
                                    <option value="Pendiente">Pendiente</option>
                                    <option value="Pagada">Pagada</option>
                                    <option value="Anulada">Anulada</option>
                                </select>
                                <button type="button" id="btn-recargar-facturas" class="btn btn-secondary">Recargar</button>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Factura</th>
                                        <th>Cita</th>
                                        <th>Paciente</th>
                                        <th>Fecha</th>
                                        <th class="text-right">Total</th>
                                        <th class="text-right">Pagado</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody id="facturas-body">
                                    <tr>
                                        <td colspan="8" class="empty-state">Cargando facturas...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </section>

                    <section class="grid-2">
                        <article class="card">
                            <div class="card-header">
                                <h3 class="card-title">Detalle de factura y pagos</h3>
                            </div>
                            <div id="factura-detalle-box">
                                <p class="empty-state">Selecciona "Detalle" en una factura para ver sus pagos.</p>
                            </div>
                        </article>

                        <article class="card">
                            <div class="card-header">
                                <h3 class="card-title">Historial por paciente</h3>
                                <form id="form-historial-paciente" class="toolbar">
                                    <input type="number" id="historial-id-paciente" min="1" placeholder="ID paciente" required>
                                    <button type="submit" class="btn btn-secondary">Consultar</button>
                                </form>
                            </div>
                            <div class="table-responsive">
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Factura</th>
                                            <th>Fecha</th>
                                            <th>Médico</th>
                                            <th class="text-right">Total</th>
                                            <th class="text-right">Saldo</th>
                                            <th>Estado</th>
                                        </tr>
                                    </thead>
                                    <tbody id="historial-paciente-body">
                                        <tr>
                                            <td colspan="6" class="empty-state">Ingresa un ID de paciente para consultar su historial.</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </article>
                    </section>
                <?php endif; ?>
            </main>
        </div>
    </div>

    <script src="js/api.js"></script>
    <?php if ($vista === 'dashboard'): ?>
        <script src="js/dashboard.js"></script>
    <?php else: ?>
        <script src="js/facturacion.js"></script>
    <?php endif; ?>
</body>

</html>