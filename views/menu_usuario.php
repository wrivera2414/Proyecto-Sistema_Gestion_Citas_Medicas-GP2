<?php

require_once __DIR__ . '/sesion.php';

?>
<div class="dropdown">
    <div
        class="profile"
        role="button"
        tabindex="0"
        data-bs-toggle="dropdown"
        aria-expanded="false"
        aria-label="Abrir menú de usuario"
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
            <li>
                <a class="dropdown-item" href="calendario.php">
                    <i class="bi bi-calendar-week me-2"></i> Calendario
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
            <button
                type="button"
                class="dropdown-item text-danger d-flex align-items-center gap-2 btn-cerrar-sesion">
                <i class="bi bi-box-arrow-right"></i>
                Cerrar sesión
            </button>
        </li>
    </ul>
</div>
<script src="js/sesion.js?v=20261207-user-menu"></script>
