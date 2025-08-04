<?php
session_start();
header('Content-Type: application/json');
require_once '../conexion/conexion.php';

$data = json_decode(file_get_contents('php://input'), true);

$tecnico = $data['tecnico'] ?? null;
$fecha = $data['fecha'] ?? null;
$pedido_id = $data['pedido_id'] ?? null;

if (!$pedido_id) {
    echo json_encode(['success' => false, 'message' => 'Datos incompletos']);
    exit;
}

// Restaurar existencias
$cons_prod = mysqli_query($conexion, "SELECT `id_inventario`, `cantidad` FROM `asignacion_temporal` WHERE `pedido_id` = '$pedido_id'");

while ($m = mysqli_fetch_assoc($cons_prod)) {
    $id_prod = $m['id_inventario'];
    $cant_prod = $m['cantidad'];

    $consult_prod = mysqli_query($conexion, "SELECT `existencia_inventario` FROM `inventario` WHERE `id_inventario` = '$id_prod'");
    $ext_prod = mysqli_fetch_assoc($consult_prod);
    
    $cantidad_producto = $ext_prod['existencia_inventario'];
    $new_total = intval($cantidad_producto) + intval($cant_prod);

    mysqli_query($conexion, "UPDATE `inventario` SET `existencia_inventario` = '$new_total' WHERE `id_inventario` = '$id_prod'");
}

// Eliminar asignaciones
$stmt = $conexion->prepare("DELETE FROM asignacion_temporal WHERE pedido_id = ?");
$stmt->bind_param("s", $pedido_id);

if ($stmt->execute()) {
    // Guardar en histórico solo si la eliminación fue exitosa
    $nombre_usuario = $_SESSION['nombre'] ?? 'Sistema';
    $mensaje = "El usuario $nombre_usuario eliminó una asignación del técnico $tecnico (fecha: $fecha)";
    $stmt_hist = $conexion->prepare("INSERT INTO historico (mensaje_historico) VALUES (?)");
    $stmt_hist->bind_param("s", $mensaje);
    $stmt_hist->execute();

    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error al eliminar: ' . $stmt->error]);
}
