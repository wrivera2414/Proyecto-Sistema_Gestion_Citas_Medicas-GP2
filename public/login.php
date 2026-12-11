<?php

declare(strict_types=1);

header('Cache-Control: no-store');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_SESSION['csrf_login'] ??= bin2hex(random_bytes(32));

$metodo = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($metodo === 'POST') {
    header('Content-Type: application/json; charset=UTF-8');

    $token = $_SESSION['csrf_login'] ?? null;
    $tokenEnviado = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    if (!is_string($token) || $token === '' || !is_string($tokenEnviado)
        || !hash_equals($token, $tokenEnviado)) {
        http_response_code(403);
        echo json_encode([
            'error' => true,
            'mensaje' => 'La sesión de seguridad venció. Recarga la página e inténtalo nuevamente.',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $datos = json_decode((string) file_get_contents('php://input'), true);

    if (!is_array($datos)) {
        http_response_code(400);
        echo json_encode([
            'error' => true,
            'mensaje' => 'JSON inválido',
        ], JSON_UNESCAPED_UNICODE);
        exit;
    }

    try {
        require_once __DIR__ . '/../controllers/authcontroller.php';

        $auth = new AuthController();
        $resultado = $auth->login($datos);
        echo json_encode($resultado, JSON_UNESCAPED_UNICODE);
    } catch (PDOException $e) {
        error_log('Error al validar el inicio de sesión: ' . $e->getMessage());
        http_response_code(500);
        echo json_encode([
            'error' => true,
            'mensaje' => 'No fue posible validar las credenciales en este momento.',
        ], JSON_UNESCAPED_UNICODE);
    }
    exit;
}

if ($metodo !== 'GET') {
    header('Content-Type: application/json; charset=UTF-8');
    http_response_code(405);
    echo json_encode([
        'error' => true,
        'mensaje' => 'Método no permitido. Utilice GET o POST',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

$mensaje = '';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_login'], ENT_QUOTES, 'UTF-8') ?>">
    <title>MediCitas | Iniciar sesión</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Arial, sans-serif;
            background: #f3f7fc;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
        }

        .login-container {
            width: 100%;
            max-width: 1050px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(31, 59, 91, 0.12);
        }

        /* PANEL IZQUIERDO */

        .welcome-panel {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #123b70, #087eaa);
            color: white;
            padding: 55px 48px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .welcome-panel::before {
            content: "";
            position: absolute;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.12);
            top: 180px;
            left: -180px;
        }

        .welcome-panel::after {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            bottom: -120px;
            right: -100px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 13px;
            position: relative;
            z-index: 1;
        }

        .brand-icon {
            width: 53px;
            height: 53px;
            background: rgba(255,255,255,0.16);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
        }

        .brand h2 {
            font-size: 25px;
            font-weight: 750;
            margin: 0;
        }

        .brand small {
            font-size: 12px;
            color: #c8e5f6;
            letter-spacing: 1px;
        }

        .welcome-content {
            position: relative;
            z-index: 1;
            margin-top: 35px;
        }

        .welcome-tag {
            display: inline-block;
            background: rgba(255,255,255,0.13);
            padding: 8px 14px;
            border-radius: 30px;
            font-size: 12px;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }

        .welcome-content h1 {
            font-size: 38px;
            line-height: 1.2;
            font-weight: 750;
            margin-bottom: 22px;
        }

        .welcome-content p {
            color: #d4e8f7;
            font-size: 15px;
            line-height: 1.8;
            max-width: 380px;
        }

        .welcome-decoration {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 40px;
        }

        .decoration-icon {
            width: 44px;
            height: 44px;
            background: rgba(255,255,255,0.13);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .welcome-decoration strong {
            display: block;
            font-size: 13px;
        }

        .welcome-decoration small {
            color: #c8e5f6;
            font-size: 11px;
        }

        .welcome-footer {
            position: relative;
            z-index: 1;
            color: #c8e5f6;
            font-size: 11px;
        }

        /* PANEL DERECHO */

        .login-panel {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-heading {
            margin-bottom: 35px;
        }

        .login-heading h3 {
            color: #17365c;
            font-weight: 750;
            font-size: 29px;
            margin-bottom: 10px;
        }

        .login-heading p {
            color: #8190a3;
            font-size: 14px;
        }

        .form-label {
            color: #344b67;
            font-size: 13px;
            font-weight: 650;
            margin-bottom: 9px;
        }

        .input-group {
            border: 1px solid #dce5ef;
            border-radius: 11px;
            overflow: hidden;
            transition: 0.2s;
            background: #fff;
        }

        .input-group:focus-within {
            border-color: #1686bd;
            box-shadow: 0 0 0 3px rgba(22,134,189,0.10);
        }

        .input-group-text {
            background: white;
            border: none;
            color: #8293a8;
            padding-left: 15px;
        }

        .form-control {
            border: none;
            box-shadow: none !important;
            padding: 13px 10px;
            font-size: 14px;
        }

        .form-control:focus {
            border: none;
        }

        .password-toggle {
            border: none;
            background: white;
            color: #8190a3;
            padding: 0 15px;
            cursor: pointer;
        }

        .password-toggle:hover {
            color: #087eaa;
        }

        .form-check-label {
            font-size: 12px;
            color: #718096;
        }

        .form-check-input:checked {
            background-color: #087eaa;
            border-color: #087eaa;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 11px;
            background: linear-gradient(100deg, #087eaa, #1261a0);
            color: white;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.3px;
            margin-top: 28px;
            transition: 0.25s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8,126,170,0.23);
        }

        .login-button i {
            margin-left: 8px;
        }

        .security-note {
            margin-top: 30px;
            padding: 13px;
            border-radius: 10px;
            background: #f2f8fc;
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .security-note i {
            font-size: 19px;
            color: #1686bd;
        }

        .security-note p {
            margin: 0;
            font-size: 11px;
            line-height: 1.5;
            color: #718096;
        }

        .login-footer {
            text-align: center;
            margin-top: 35px;
            color: #9aa7b6;
            font-size: 11px;
        }

        .alert {
            font-size: 13px;
        }

        /* RESPONSIVE */

        @media (max-width: 800px) {
            .login-container {
                max-width: 480px;
                grid-template-columns: 1fr;
            }

            .welcome-panel {
                min-height: 280px;
                padding: 35px;
            }

            .welcome-content {
                margin-top: 35px;
            }

            .welcome-content h1 {
                font-size: 29px;
            }

            .welcome-content p {
                font-size: 13px;
            }

            .welcome-decoration,
            .welcome-footer {
                display: none;
            }

            .login-panel {
                padding: 40px 30px;
            }
        }

        @media (max-width: 420px) {
            body {
                padding: 12px;
            }

            .login-panel {
                padding: 35px 22px;
            }

            .welcome-panel {
                padding: 28px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <!-- PANEL DE BIENVENIDA -->

    <section class="welcome-panel">

        <div class="brand">
            <div class="brand-icon">
                <i class="bi bi-heart-pulse-fill"></i>
            </div>

            <div>
                <h2>MediCitas</h2>
                <small>GESTIÓN MÉDICA</small>
            </div>
        </div>

        <div class="welcome-content">

            <span class="welcome-tag">
                <i class="bi bi-shield-check"></i>
                SISTEMA DE GESTIÓN MÉDICA
            </span>

            <h1>Bienvenido a una nueva forma de cuidar.</h1>

            <p>
                Gestiona la atención médica de manera sencilla,
                organizada y eficiente. Tu trabajo ayuda a brindar
                una mejor experiencia a cada paciente.
            </p>

            <div class="welcome-decoration">

                <div class="decoration-icon">
                    <i class="bi bi-heart-pulse"></i>
                </div>

                <div>
                    <strong>Atención con calidad</strong>
                    <small>Organización, confianza y compromiso.</small>
                </div>

            </div>

        </div>

        <div class="welcome-footer">
            MediCitas © 2026 · Todos los derechos reservados
        </div>

    </section>

    <!-- PANEL DE ACCESO -->

    <section class="login-panel">

        <div class="login-heading">
            <h3>Iniciar sesión</h3>
            <p>Ingresa tus credenciales para acceder al sistema.</p>
        </div>

        <div id="mensajeError" class="alert alert-danger d-none" role="alert">
            <i class="bi bi-exclamation-circle me-2"></i>
            <span id="textoError">Completa correctamente tus datos de acceso.</span>
        </div>

        <form id="formLogin">

            <div class="mb-4">

                <label for="usuario" class="form-label">
                    Correo electrónico
                </label>

                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>

                    <input
                        type="email"
                        id="usuario"
                        name="correo"
                        class="form-control"
                        placeholder="Ingresa tu correo"
                        autocomplete="username"
                        required>
                </div>

            </div>

            <div class="mb-3">

                <label for="contrasena" class="form-label">
                    Contraseña
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        id="contrasena"
                        class="form-control"
                        placeholder="Ingresa tu contraseña"
                        autocomplete="current-password"
                        required>

                    <button
                        class="password-toggle"
                        type="button"
                        id="mostrarPassword"
                        aria-label="Mostrar contraseña">

                        <i class="bi bi-eye" id="iconoPassword"></i>

                    </button>

                </div>

            </div>

            <div class="d-flex justify-content-between align-items-center mt-4">

                <div class="form-check">
                    <input
                        class="form-check-input"
                        type="checkbox"
                        id="recordar">

                    <label class="form-check-label" for="recordar">
                        Recordar usuario
                    </label>
                </div>

            </div>

            <button type="submit" class="login-button">

                Ingresar al sistema

                <i class="bi bi-arrow-right"></i>

            </button>

        </form>

        <div class="security-note">

            <i class="bi bi-shield-lock-fill"></i>

            <p>
                Acceso exclusivo para personal autorizado.
                Protegemos la información de nuestra clínica.
            </p>

        </div>

        <div class="login-footer">
            MediCitas · Plataforma de administración médica
        </div>

    </section>

</div>

<script>

const formulario = document.getElementById("formLogin");
const usuario = document.getElementById("usuario");
const contrasena = document.getElementById("contrasena");
const recordar = document.getElementById("recordar");
const mensajeError = document.getElementById("mensajeError");

const botonMostrar = document.getElementById("mostrarPassword");
const iconoPassword = document.getElementById("iconoPassword");

// Mostrar u ocultar contraseña

botonMostrar.addEventListener("click", function() {

    if (contrasena.type === "password") {

        contrasena.type = "text";
        iconoPassword.className = "bi bi-eye-slash";

    } else {

        contrasena.type = "password";
        iconoPassword.className = "bi bi-eye";

    }

});

// Recordar usuario

const usuarioGuardado = localStorage.getItem("medicitas_usuario");

if (usuarioGuardado) {
    usuario.value = usuarioGuardado;
    recordar.checked = true;
}

const textoError = document.getElementById("textoError");

function mostrarError(texto) {
    if (textoError) {
        textoError.textContent = texto;
    }
    mensajeError.classList.remove("d-none");
}

// Inicio de sesión conectado al endpoint AuthController (POST JSON)

formulario.addEventListener("submit", async function(evento) {

    evento.preventDefault();
    mensajeError.classList.add("d-none");

    const nombreUsuario = usuario.value.trim();
    const clave = contrasena.value;

    if (!nombreUsuario || !clave) {
        mostrarError("Completa correctamente tus datos de acceso.");
        return;
    }

    if (recordar.checked) {
        localStorage.setItem("medicitas_usuario", nombreUsuario);
    } else {
        localStorage.removeItem("medicitas_usuario");
    }

    try {
        const respuesta = await fetch("login.php", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-Token": document.querySelector('meta[name="csrf-token"]')?.content || ""
            },
            body: JSON.stringify({
                correo: nombreUsuario,
                contrasena: clave
            })
        });

        const resultado = await respuesta.json();

        if (!respuesta.ok || resultado.error) {
            mostrarError(resultado.mensaje || "No se pudo iniciar sesión.");
            return;
        }

        window.location.href = "menu.php";
    } catch (error) {
        mostrarError("Error de conexión con el servidor.");
    }

});

</script>

</body>
</html>
