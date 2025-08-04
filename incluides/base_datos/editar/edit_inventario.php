<?php
session_start();

include "../conexion/conexion.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id_inventario'];
    $descripcion = $_POST['descripcion_inventario'];
    $descripcion_anterior = $_POST['descripcion_inventario_anterior'];
    $existencia = $_POST['existencia_inventario'];
    $existencia_anterior = $_POST['existencia_inventario_anterior'];
    $stock = $_POST['stock_inventario'];
    $stock_anterior = $_POST['stock_inventario_anterior'];
    $fecha = date("Y-m-d h:i:s");
    $img_edit = 0;

    $imgNombre = '';
    if (isset($_FILES['img_inventario']) && $_FILES['img_inventario']['error'] === UPLOAD_ERR_OK) {
        $tmpName = $_FILES['img_inventario']['tmp_name'];
        $imgNombre = uniqid() . "_" . basename($_FILES['img_inventario']['name']);
        move_uploaded_file($tmpName, '../../uploads/' . $descripcion . '.jpg');
        $img_edit = 1;
    }

    $mensajes = [];

    if ($descripcion != $descripcion_anterior) {
        $mensajes[] = "cambió la descripción de '$descripcion_anterior' a '$descripcion'";
    }
    if ($existencia != $existencia_anterior) {
        $mensajes[] = "cambió la existencia de $existencia_anterior a $existencia del producto '$descripcion'";
    }
    if ($stock != $stock_anterior) {
        $mensajes[] = "cambió el stock mínimo de $stock_anterior a $stock del producto '$descripcion'";
    }
    if ($img_edit === 1) {
        $mensajes[] = "cambió la imagen del producto '$descripcion'";
    }

    // Registro en histórico seguro
    if (!empty($mensajes)) {
        $mensaje = 'El usuario ' . $_SESSION['nombre'] . ' ' . implode(', ', $mensajes) . '.';

        $stmt_h = $conexion->prepare("INSERT INTO `historico`(`mensaje_historico`) VALUES (?)");
        $stmt_h->bind_param('s', $mensaje);
        $stmt_h->execute();
    }

    $sql = "UPDATE inventario SET 
                descripcion_inventario = ?, 
                existencia_inventario = ?, 
                stock_inventario = ?";

    $params = [$descripcion, $existencia, $stock];

    if ($imgNombre !== '') {
        $sql .= ", img_inventario = ?";
        $params[] = $descripcion . '.jpg';
    }

    $sql .= " WHERE id_inventario = ?";
    $params[] = $id;

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);

    if ($stmt->execute()) {
        echo json_encode(["success" => true, "message" => "Material actualizado correctamente."]);
    } else {
        echo json_encode(["success" => false, "message" => "Error al actualizar el material."]);
    }
}