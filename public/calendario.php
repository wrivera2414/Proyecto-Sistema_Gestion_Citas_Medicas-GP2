<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/views/sesion.php';
require_once dirname(__DIR__) . '/models/CitaModel.php';

if (!in_array($rolCodigo, CitaModel::ROLES_AGENDA, true) && $rolCodigo !== 'Medico') {
    header('Location: menu.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MediCitas | Calendario de citas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <script src="js/tema.js?v=20261207-electric"></script>
    <link rel="stylesheet" href="css/estilos.css?v=20261210-calendar">
</head>

<body>
<div class="app-container">
    <?php require dirname(__DIR__) . '/views/sidebar.php'; ?>

    <main class="main-content">
        <header class="topbar">
            <div>
                <h5>Calendario de citas</h5>
                <p>Consulta las citas agendadas por día y horario.</p>
            </div>
            <div class="topbar-actions">
                <button class="icon-button" type="button" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                </button>
                <?php require dirname(__DIR__) . '/views/menu_usuario.php'; ?>
            </div>
        </header>

        <section class="section-card appointment-calendar-section">
            <div id="errorCalendarioCitas" class="alert alert-danger d-none" role="alert"></div>
            <div id="calendarioCitas" aria-label="Calendario semanal de citas"></div>
        </section>

        <footer class="footer">
            MediCitas © <?= date('Y') ?> · Sistema de gestión de citas médicas
        </footer>
    </main>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@6.1.15/locales-all.global.min.js"></script>
<script src="js/calendario.js?v=20261210-calendar" defer></script>
</body>
</html>
