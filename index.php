<?php
require_once "incluides/base_datos/conexion/conexion.php";
session_start();

$mensajeError = '';
$mostrarAlerta = false;

// Forzar HTTPS
if (empty($_SERVER['HTTPS']) || $_SERVER['HTTPS'] === 'off') {
    $httpsUrl = 'https://' . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    header("Location: $httpsUrl");
    exit;
}

// Configuración de la llave
define('METHOD', 'AES-256-CBC');
$secretKey = 'xY7p2W9sL0rMd4eVzBt1fHbK3nQgJ5Tc'; // llave proporcionada
$secretIv = '1b2d3f4h5j6k7m8n'; // usa un vector de inicialización de prueba de 16 caracteres

function descifrar($string, $secretKey, $secretIv)
{
    return openssl_decrypt(
        base64_decode($string),
        METHOD,
        $secretKey,
        0,
        substr(hash('sha256', $secretIv), 0, 16)
    );
}

// Protección básica contra fuerza bruta
if (!isset($_SESSION['intentos_login'])) {
    $_SESSION['intentos_login'] = 0;
}

if ($_SESSION['intentos_login'] >= 5) {
    $mensajeError = 'Demasiados intentos fallidos. Intenta más tarde.';
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['usuario'] ?? '');
    $claveIngresada = trim($_POST['clave'] ?? '');

    // Validación de longitud y contenido básico
    if (empty($usuario) || empty($claveIngresada)) {
        $_SESSION['error_login'] = 'Debes ingresar usuario y contraseña.';
        header('location: login.php');
        exit;
    }

    if (strlen($usuario) > 50 || strlen($claveIngresada) > 100) {
        $_SESSION['error_login'] = 'Usuario o contraseña demasiado largos.';
        header('location: login.php');
        exit;
    }

    $stmt = $conexion->prepare("SELECT * FROM user WHERE nombre_user = ?");
    $stmt->bind_param("s", $usuario);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado && $resultado->num_rows > 0) {
        $dato = $resultado->fetch_assoc();
        $claveCifrada = $dato['pass_user'];
        $claveDescifrada = descifrar($claveCifrada, $secretKey, $secretIv);

        if ($dato['estado_user'] != "inactivo") {
            if ($claveIngresada === $claveDescifrada) {
                $_SESSION['intentos_login'] = 0; // Reset
                $_SESSION['active'] = true;
                $_SESSION['id_usuario'] = $dato['id_user'];
                $_SESSION['nombre'] = $dato['nombre_user'];
                $_SESSION['rol'] = $dato['tipo_user'];
                header('location: redirigir.php');
                exit;
            } else {
                $_SESSION['intentos_login']++;
                $_SESSION['error_login'] = 'Usuario o contraseña incorrectos';
                header('location: index.php');
                exit;
            }
        } else {
            $_SESSION['intentos_login']++;
            $_SESSION['error_login'] = 'Usuario deshabilitado';
            header('location: index.php');
            exit;
        }
    } else {
        $_SESSION['intentos_login']++;
        $_SESSION['error_login'] = 'Usuario o contraseña incorrectos';
        header('location: index.php');
        exit;
    }
}

if (!empty($_SESSION['error_login'])) {
    $mensajeError = $_SESSION['error_login'];
    unset($_SESSION['error_login']);
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Login - DigitalNet</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="incluides/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="incluides/assets/css/sb-admin-2.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        body,
        html {
            height: 100%;
        }

        .login-container {
            min-height: 100vh;
        }
    </style>
</head>

<body class="bg-gradient-primary">
    <div class="container login-container d-flex justify-content-center align-items-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-body">
                    <div class="text-center mb-3 p-2" style="background-color:rgba(7, 57, 150, 0.71); border-radius: 10px;">
                        <img src="incluides/assets/img/logo_blanco.png" id="imagen" width="190" height="70" alt="Logo DigitalNet">
                    </div>
                    <h4 class="text-center mb-4">Sistema de Inventario</h4>
                    <form id="loginForm" method="POST" autocomplete="off">
                        <div class="form-group">
                            <input type="text" name="usuario" class="form-control" placeholder="Usuario">
                        </div>
                        <div class="form-group mt-3">
                            <input type="password" name="clave" class="form-control" placeholder="Contraseña">
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary w-100">Ingresar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- jQuery y Bootstrap -->
    <script src="incluides/assets/vendor/jquery/jquery.min.js"></script>
    <script src="incluides/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Validación JS -->
    <script>
        document.getElementById("loginForm").addEventListener("submit", function(e) {
            const usuario = document.querySelector('[name="usuario"]').value.trim();
            const clave = document.querySelector('[name="clave"]').value.trim();

            if (usuario === "" || clave === "") {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Campos requeridos',
                    text: 'Debes ingresar usuario y contraseña.'
                });
            }
        });
    </script>

    <?php if (!empty($mensajeError)): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error de autenticación',
                    text: <?= json_encode($mensajeError) ?>
                }).then(() => {
                    document.querySelector('[name="usuario"]').value = '';
                    document.querySelector('[name="clave"]').value = '';
                    <?php if ($mensajeError === 'Demasiados intentos fallidos. Intenta más tarde.'): ?>
                        document.querySelector('[name="usuario"]').disabled = true;
                        document.querySelector('[name="clave"]').disabled = true;
                        document.querySelector('button[type="submit"]').disabled = true;
                    <?php endif; ?>
                });
            });
        </script>
    <?php endif; ?>
</body>

</html>