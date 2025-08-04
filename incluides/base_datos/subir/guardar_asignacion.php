<?php
include "../conexion/conexion.php";
session_start();

header('Content-Type: application/json');
$response = ['success' => false, 'message' => ''];

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['tecnico']) || !isset($data['materiales']) || !is_array($data['materiales'])) {
        throw new Exception('Datos incompletos');
    }

    $tecnico = $data['tecnico'];
    $materiales = $data['materiales'];
    $id_user = $_SESSION['id_usuario'] ?? null;
    $fecha = date("Y-m-d");

    if (!$id_user) {
        throw new Exception('Sesión inválida');
    }

    // Verifica si ya existe un pedido para ese técnico hoy
    $verifica = $conexion->prepare("SELECT COUNT(*) AS total FROM asignacion_temporal WHERE tecnico = ? AND DATE(fecha_asignacion) = ?");
    $verifica->bind_param("ss", $tecnico, $fecha);
    $verifica->execute();
    $verifica->bind_result($total);
    $verifica->fetch();
    $verifica->close();

    if ($total > 0) {
        throw new Exception("Ya existe un pedido registrado hoy para el técnico '$tecnico'");
    }

    // Crear identificador de pedido
    $pedido_id = "PED_" . strtoupper(preg_replace('/\s+/', '_', $tecnico)) . "_" . date("Y/m/d_H:i");

    $fechaCompleta = date("Y-m-d H:i:s");

    $stmt = $conexion->prepare("INSERT INTO asignacion_temporal (id_inventario, pedido_id, descripcion, cantidad, tecnico, id_user, fecha_asignacion) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ississs", $id, $pedido_id, $descripcion, $cantidad, $tecnico, $id_user, $fechaCompleta);

    $update = $conexion->prepare("UPDATE inventario SET existencia_inventario = existencia_inventario - ? WHERE id_inventario = ?");
    $update->bind_param("ii", $cantidad, $id);

    foreach ($materiales as $m) {
        if (!isset($m['id'], $m['descripcion'], $m['cantidad'])) continue;

        $id = (int)$m['id'];
        $descripcion = $m['descripcion'];
        $cantidad = (int)$m['cantidad'];

        $stmt->execute();
        $update->execute();
    }

    $response['success'] = true;

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
