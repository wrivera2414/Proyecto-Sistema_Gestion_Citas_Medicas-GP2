<?php require_once dirname(__DIR__) . '/views/sesion.php'; ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Panel de control</title>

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
    const urlLogout = '../public/logout.php'; // Cambia esta ruta si tu archivo logout está en otra carpeta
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