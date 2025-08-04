<?php
include "../conexion/conexion.php";
session_start();

$response = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $descripcion = $_POST['descripcion_inventario'] ?? '';
    $existencia = $_POST['existencia_inventario'] ?? 0;
    $stock = $_POST['stock_inventario'] ?? 0;

    // Procesar imagen
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === 0) {
        $carpetaDestino = '../../uploads/';
        if (!is_dir($carpetaDestino)) {
            mkdir($carpetaDestino, 0755, true);
        }

        $nombreOriginal = basename($_FILES['imagen']['name']);
        $extension = strtolower(pathinfo($nombreOriginal, PATHINFO_EXTENSION));
        $nombreNuevo = uniqid('img_') . '.' . $descripcion;
        $rutaCompleta = $carpetaDestino . $nombreNuevo;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $rutaCompleta)) {
            $rutaBD = $nombreNuevo; // Ruta que se guardará en la base de datos

            // Guardar en BD
            $stmt = $conexion->prepare("INSERT INTO inventario (descripcion_inventario, existencia_inventario, stock_inventario, img_inventario) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("siis", $descripcion, $existencia, $stock, $rutaBD);

            if ($stmt->execute()) {
                $response['success'] = true;

                $usuario = $_SESSION['nombre'] ?? 'Sistema';
                $mensaje = "El usuario $usuario agrego el producto  $descripcion con la cantidad de $existencia piezas.";
                mysqli_query($conexion, "INSERT INTO historico (mensaje_historico) VALUES ('$mensaje')");

                $response['message'] = 'Material agregado exitosamente.';
            } else {
                $response['success'] = false;
                $response['message'] = 'Error al guardar en la base de datos.';
            }
            $stmt->close();
        } else {
            $response['success'] = false;
            $response['message'] = 'No se pudo subir la imagen.';
        }
    } else {
        $response['success'] = false;
        $response['message'] = 'Imagen no válida.';
    }
} else {
    $response['success'] = false;
    $response['message'] = 'Método no permitido.';
}

header('Content-Type: application/json');
echo json_encode($response);

?>
