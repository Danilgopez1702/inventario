<?php
session_start();

// Validar si el usuario inició sesión
if (empty($_SESSION['active'])) {
    header('location: ../../../index.php');
    exit;
}

// Validar tiempo de inactividad (10 min)
$inactivo = 600;
if (isset($_SESSION['tiempo'])) {
    $vida_session = time() - $_SESSION['tiempo'];
    if ($vida_session > $inactivo) {
        session_unset();
        session_destroy();
        header("Location: ../../../index.php");
        exit();
    } else {
        $_SESSION['tiempo'] = time();
    }
} else {
    $_SESSION['tiempo'] = time();
}

// Validar permisos de roles
function verificarPermisos(array $rolesPermitidos) {
    if (!isset($_SESSION['rol']) || !in_array($_SESSION['rol'], $rolesPermitidos)) {
        header("Location: ../../sin_permiso.php");
        exit;
    }
}