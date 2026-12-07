<?php require_once dirname(__DIR__) . '/views/sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Panel de control</title>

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

    <li>
        <a class="dropdown-item" href="pacientes.php">
            <i class="bi bi-people me-2"></i> Pacientes
        </a>
    </li>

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

    <li>
        <a class="dropdown-item" href="consultas.php">
            <i class="bi bi-clipboard2-heart me-2"></i> Consultas
        </a>
    </li>

    <li>
        <a class="dropdown-item" href="citas.php">
            <i class="bi bi-calendar-check me-2"></i> Citas médicas
        </a>
    </li>

    <li>
        <a class="dropdown-item" href="facturacion.php">
            <i class="bi bi-receipt me-2"></i> Facturación
        </a>
    </li>

    <?php if ($rolUsuario === 'Administrador'): ?>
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

        <section class="stats-grid">

            <article class="stat-card">
                <div class="stat-icon blue">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <span>Citas de hoy</span>
                <h3>24</h3>
                <small>Dato de demostración</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon green">
                    <i class="bi bi-people"></i>
                </div>
                <span>Total pacientes</span>
                <h3>186</h3>
                <small>Dato de demostración</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon purple">
                    <i class="bi bi-person-badge"></i>
                </div>
                <span>Médicos registrados</span>
                <h3>12</h3>
                <small>Dato de demostración</small>
            </article>

            <article class="stat-card">
                <div class="stat-icon orange">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <span>Ingresos del mes</span>
                <h3>L. 32,500</h3>
                <small>Dato de demostración</small>
            </article>

        </section>

        <section class="appointments-section">

            <div class="section-heading">
                <div>
                    <h5>Próximas citas</h5>
                    <p>Agenda médica del día</p>
                </div>

                <button type="button" class="btn-primary-custom" disabled>
                    <i class="bi bi-plus-lg"></i>
                    Nueva cita
                </button>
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
                        <tr>
                            <td><strong>María López</strong></td>
                            <td>Dr. Carlos Méndez</td>
                            <td>08:00 AM</td>
                            <td>Cardiología</td>
                            <td><span class="status confirmed">Confirmada</span></td>
                        </tr>

                        <tr>
                            <td><strong>José Hernández</strong></td>
                            <td>Dra. Ana Flores</td>
                            <td>09:30 AM</td>
                            <td>Pediatría</td>
                            <td><span class="status pending">Pendiente</span></td>
                        </tr>

                        <tr>
                            <td><strong>Laura Martínez</strong></td>
                            <td>Dr. Roberto Díaz</td>
                            <td>10:00 AM</td>
                            <td>Medicina general</td>
                            <td><span class="status confirmed">Confirmada</span></td>
                        </tr>

                        <tr>
                            <td><strong>Pedro Sánchez</strong></td>
                            <td>Dra. Elena Cruz</td>
                            <td>11:30 AM</td>
                            <td>Dermatología</td>
                            <td><span class="status pending">Pendiente</span></td>
                        </tr>
                    </tbody>

                </table>

            </div>

            <p class="demo-notice">
                <i class="bi bi-info-circle"></i>
                Información ficticia utilizada únicamente para demostración.
            </p>

        </section>

        <footer class="footer">
            MediCitas © 2026 · Sistema de gestión de citas médicas
        </footer>

    </main>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const botonesLogout = document.querySelectorAll('.btn-cerrar-sesion');
    const urlLogout = 'logout.php';
    const urlLogin  = 'login.php';       // Cambia este nombre si tu pantalla de login se llama distinto (ej. index.php)

    botonesLogout.forEach((btn) => {
        btn.addEventListener('click', async () => {
            btn.disabled = true;
            try {
                const resp = await fetch(urlLogout, { method: 'POST' });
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