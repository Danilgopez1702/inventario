<?php
require_once '../../base_datos/conexion/conexion.php';
session_start();
header('Content-Type: application/json');

$pedido_id = $_GET['pedido_id'] ?? null;

if (!$pedido_id) {
    echo json_encode(['success' => false, 'message' => 'Falta el pedido_id']);
    exit;
}

// Obtener los datos del pedido
$query = $conexion->prepare("SELECT * FROM asignacion_temporal WHERE pedido_id = ?");
$query->bind_param("s", $pedido_id);
$query->execute();
$result = $query->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'Pedido no encontrado']);
    exit;
}

// Preparar la sentencia para insertar en la tabla de autorizados
$insert = $conexion->prepare("
    INSERT INTO asignaciones_autorizadas 
    (id_inventario, pedido_id, descripcion, cantidad, tecnico, id_user, fecha_autorizacion) 
    VALUES (?, ?, ?, ?, ?, ?, NOW())
");

$insert->bind_param("issisi", $id_inventario, $pedido_id_out, $descripcion, $cantidad, $tecnico, $id_user);

$stock_por_producto = []; // [id_inventario => cantidad_total]

while ($row = $result->fetch_assoc()) {
    // Valores para el insert
    $id_inventario = $row['id_inventario'];
    $pedido_id_out = $row['pedido_id'];
    $descripcion = $row['descripcion'];
    $cantidad = $row['cantidad'];
    $tecnico = $row['tecnico'];
    $id_user = $row['id_user'];

    // Ejecutar el insert
    $insert->execute();

    // Sumar la cantidad por producto
    // NUEVO código que asegura array asociativo
    if (!isset($stock_por_producto[$id_inventario])) {
        $stock_por_producto[$id_inventario] = [
            'cantidad' => 0,
            'descripcion' => $descripcion
        ];
    }
    $stock_por_producto[$id_inventario]['cantidad'] += $cantidad;
}

// Actualizar stock directamente con SQL sin bind_param
foreach ($stock_por_producto as $id_inv => $datos) {
    $cant_total = $datos['cantidad'];
    $nombre_producto = $datos['descripcion'];

    $sql_update = "UPDATE inventario SET existencia_inventario = existencia_inventario - $cant_total WHERE id_inventario = $id_inv";
    if (!mysqli_query($conexion, $sql_update)) {
        echo json_encode(['success' => false, 'message' => 'Error al actualizar inventario: ' . mysqli_error($conexion)]);
        exit;
    }
}

// Eliminar las asignaciones temporales autorizadas
$delete = $conexion->prepare("DELETE FROM asignacion_temporal WHERE pedido_id = ?");
$delete->bind_param("s", $pedido_id);
$delete->execute();

// (Opcional) Registrar en histórico
$usuario = $_SESSION['nombre'] ?? 'Sistema';
$mensaje = "El usuario $usuario autorizó el pedido $pedido_id para el técnico $tecnico.";
mysqli_query($conexion, "INSERT INTO historico (mensaje_historico) VALUES ('$mensaje')");

echo json_encode(['success' => true]);
