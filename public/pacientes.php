
<?php
$paginaActual = basename($_SERVER['PHP_SELF']);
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

    <a href="menu.php" class="menu-link">
        <i class="bi bi-grid-1x2-fill"></i>
        <span>Dashboard</span>
    </a>

    <a href="pacientes.php" class="menu-link active">
        <i class="bi bi-people"></i>
        <span>Pacientes</span>
    </a>

    <a href="medicos.php" class="menu-link">
        <i class="bi bi-person-badge"></i>
        <span>Médicos</span>
    </a>

    <a href="especialidades.php" class="menu-link">
        <i class="bi bi-clipboard2-pulse"></i>
        <span>Especialidades</span>
    </a>

    <a href="consultas.php" class="menu-link">
        <i class="bi bi-clipboard2-heart"></i>
        <span>Consultas</span>
    </a>

    <a href="citas.php" class="menu-link">
        <i class="bi bi-calendar2-check"></i>
        <span>Citas médicas</span>
    </a>

    <a href="facturacion.php" class="menu-link">
        <i class="bi bi-receipt"></i>
        <span>Facturación</span>
    </a>

</nav>


        <div class="sidebar-footer">
            <div class="user-avatar">JF</div>
            <div>
                <strong>Administrador</strong>
                <small>Panel de gestión</small>
            </div>
            <i class="bi bi-three-dots"></i>
        </div>

    </aside>

    <main class="main-content">

        <header class="topbar">
            <div>
                <h5>Gestión de pacientes</h5>
                <p>Administra la información de los pacientes registrados</p>
            </div>

            <div class="topbar-actions">
                <button class="icon-button" aria-label="Notificaciones">
                    <i class="bi bi-bell"></i>
                </button>

                <div class="profile">
                    <div class="profile-avatar">JF</div>
                    <div>
                        <strong>Juan Francisco</strong>
                        <small>Administrador</small>
                    </div>
                </div>
            </div>
        </header>

        <section class="appointments-section">

            <div class="section-heading">
                <div>
                    <h5>Directorio de pacientes</h5>
                    <p>Consulta y administra los registros de pacientes</p>
                </div>

                <button class="btn-primary-custom"
                    data-bs-toggle="modal"
                    data-bs-target="#modalPaciente">
                    <i class="bi bi-plus-lg"></i>
                    Nuevo paciente
                </button>
            </div>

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
                            placeholder="Buscar por nombre o identidad">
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
                        <tr>
                            <td colspan="6" class="text-center py-5 text-secondary">
                                <i class="bi bi-people fs-2 d-block mb-2"></i>
                                Todavía no hay pacientes cargados.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <p class="demo-notice">
                <i class="bi bi-info-circle"></i>
                Los registros se mostrarán aquí cuando conectemos el módulo con la base de datos.
            </p>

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

            <form id="formPaciente">
                <div class="modal-body">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <label for="nombres" class="form-label">
                                Nombres *
                            </label>
                            <input type="text" class="form-control"
                                id="nombres" name="nombres"
                                required maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label for="apellidos" class="form-label">
                                Apellidos *
                            </label>
                            <input type="text" class="form-control"
                                id="apellidos" name="apellidos"
                                required maxlength="100">
                        </div>

                        <div class="col-md-6">
                            <label for="identidad" class="form-label">
                                Identidad
                            </label>
                            <input type="text" class="form-control"
                                id="identidad" name="identidad"
                                maxlength="20">
                        </div>

                        <div class="col-md-6">
                            <label for="telefono" class="form-label">
                                Teléfono
                            </label>
                            <input type="tel" class="form-control"
                                id="telefono" name="telefono"
                                maxlength="20">
                        </div>

                        <div class="col-md-6">
                            <label for="fecha_nacimiento" class="form-label">
                                Fecha de nacimiento
                            </label>
                            <input type="date" class="form-control"
                                id="fecha_nacimiento"
                                name="fecha_nacimiento">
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
                                rows="3"></textarea>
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
<script src="js/app.js"></script>

</body>
</html>
