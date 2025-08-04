<?php
session_start();
require_once '../conexion/conexion.php';

$id = $_POST['id_user'];
$nombre = $_POST['nombre_user'];
$tipo = $_POST['tipo_user'];
$estado = $_POST['estado_user'];



// Obtener datos anteriores del usuario
$stmtSelect = $conexion->prepare("SELECT nombre_user, tipo_user, estado_user FROM user WHERE id_user = ?");
$stmtSelect->bind_param("i", $id);
$stmtSelect->execute();
$result = $stmtSelect->get_result();
$anterior = $result->fetch_assoc();
$stmtSelect->close();

// Actualizar usuario
$stmt = $conexion->prepare("UPDATE user SET nombre_user = ?, tipo_user = ?, estado_user = ? WHERE id_user = ?");
$stmt->bind_param("sssi", $nombre, $tipo, $estado, $id);

if ($stmt->execute()) {

    // Armar mensaje histórico
    $mensaje = 'El usuario ' . $_SESSION['nombre'];

    if ($anterior['nombre_user'] !== $nombre) {
        $mensaje .= " modificó el nombre de '{$anterior['nombre_user']}' a '$nombre'.";
    }
    if ($anterior['tipo_user'] !== $tipo) {
        $mensaje .= " modificó el tipo de '{$anterior['tipo_user']}' a '$tipo'.";
    }
    if ($anterior['estado_user'] !== $estado) {
        $mensaje .= " modificó el estado de '{$anterior['estado_user']}' a '$estado'.";
    }

    // Insertar en histórico
    $stmtHist = $conexion->prepare("INSERT INTO historico (mensaje_historico, fecha_historico) VALUES (?, NOW())");
    $stmtHist->bind_param("s", $mensaje);
    $stmtHist->execute();
    $stmtHist->close();

    echo "ok";
} else {
    echo "Error al actualizar";
}

$stmt->close();
