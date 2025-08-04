<?php
session_start();
header('Content-Type: application/json');
require_once '../conexion/conexion.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_inventario'] ?? null;

    if ($id) {

        $cons_producto = mysqli_query($conexion,"SELECT `descripcion_inventario`, `existencia_inventario` FROM `inventario` WHERE `id_inventario` = '$id'");
        $ext_producto = mysqli_fetch_assoc($cons_producto);

        $mensaje = 'El usuario ' . $_SESSION['nombre'] . ' elimino el producto: ' . $ext_producto['descripcion_inventario'] . ' con la cantidad de '. $ext_producto['existencia_inventario'] . ' piezas';

        $historico = mysqli_query($conexion, "INSERT INTO `historico`(`mensaje_historico`) VALUES ('$mensaje')");

        $stmt = $conexion->prepare("DELETE FROM inventario WHERE id_inventario = ?");
        $stmt->bind_param('i', $id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'message' => 'No se pudo eliminar el material.']);
        }

        $stmt->close();
    } else {
        echo json_encode(['success' => false, 'message' => 'ID inválido.']);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Método no permitido.']);
}
