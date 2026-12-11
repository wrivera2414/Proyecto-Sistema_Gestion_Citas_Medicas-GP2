<aside class="sidebar">

        <a href="menu.php" class="brand" aria-label="Volver al dashboard">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>
            <div>
                <h4>MediCitas</h4>
                <small>Gestión médica</small>
            </div>
        </a>

        <div class="menu-label">MENÚ PRINCIPAL</div>

        <nav class="menu">

            <a href="menu.php"
               class="menu-link <?= $paginaActual === 'menu.php' ? 'active' : '' ?>">
                <i class="bi bi-grid-1x2-fill"></i>
                <span>Dashboard</span>
            </a>

            <?php if (in_array($rolCodigo, ['Administrador', 'Recepcionista'], true)): ?>
                <a href="pacientes.php"
                   class="menu-link <?= $paginaActual === 'pacientes.php' ? 'active' : '' ?>">
                    <i class="bi bi-people"></i>
                    <span>Pacientes</span>
                </a>
            <?php endif; ?>

            <?php if ($rolCodigo === 'Administrador'): ?>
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
            <?php endif; ?>

            <?php if (in_array($rolCodigo, ['Administrador', 'Medico'], true)): ?>
                <a href="horarios.php"
                   class="menu-link <?= $paginaActual === 'horarios.php' ? 'active' : '' ?>">
                    <i class="bi bi-clock-history"></i>
                    <span>Horarios médicos</span>
                </a>
            <?php endif; ?>

            <?php if (in_array($rolCodigo, ['Administrador', 'Medico'], true)): ?>
                <a href="consultas.php"
                   class="menu-link <?= $paginaActual === 'consultas.php' ? 'active' : '' ?>">
                    <i class="bi bi-clipboard2-heart"></i>
                    <span>Consultas</span>
                </a>
            <?php endif; ?>

            <?php if (in_array($rolCodigo, ['Administrador', 'Recepcionista', 'Medico'], true)): ?>
                <a href="citas.php"
                   class="menu-link <?= $paginaActual === 'citas.php' ? 'active' : '' ?>">
                    <i class="bi bi-calendar2-check"></i>
                    <span>Citas médicas</span>
                </a>
                <a href="calendario.php"
                   class="menu-link <?= $paginaActual === 'calendario.php' ? 'active' : '' ?>">
                    <i class="bi bi-calendar-week"></i>
                    <span>Calendario</span>
                </a>
            <?php endif; ?>

            <?php if ($rolCodigo === 'Administrador'): ?>
                <a href="facturacion.php"
                   class="menu-link <?= $paginaActual === 'facturacion.php' ? 'active' : '' ?>">
                    <i class="bi bi-receipt"></i>
                    <span>Facturación</span>
                </a>
            <?php endif; ?>
            <?php if ($rolCodigo === 'Administrador'): ?>
             <a href="usuarios.php"
                 class="menu-link <?= $paginaActual === 'usuarios.php' ? 'active' : '' ?>">
                    <i class="bi bi-person-gear"></i>
                     <span>Gestión de usuarios</span>
             </a>
            <?php endif; ?>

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
