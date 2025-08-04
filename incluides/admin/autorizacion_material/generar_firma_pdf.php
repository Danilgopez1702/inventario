<?php
require_once '../../vendor/autoload.php';
require_once '../../base_datos/conexion/conexion.php';

$pedido_id = $_GET['pedido_id'] ?? '';

if (!$pedido_id) {
    die("Falta el parámetro pedido_id");
}

// Obtener los materiales del pedido
$sql = "SELECT aa.descripcion, aa.cantidad, aa.tecnico, u.nombre_user
        FROM asignaciones_autorizadas aa
        INNER JOIN user u ON aa.id_user = u.id_user
        WHERE aa.pedido_id = ?";

$stmt = $conexion->prepare($sql);
$stmt->bind_param("s", $pedido_id);
$stmt->execute();
$result = $stmt->get_result();

$materiales = [];
$tecnico = '';
$usuario = '';
foreach ($result as $row) {
    $materiales[] = $row;
    $tecnico = $row['tecnico'];
    $usuario = $row['nombre_user'];
}

// Crear HTML del PDF
$html = ' 
<style>
body { font-family: Arial; font-size: 12pt; }
.encabezado { text-align: center; }
.logo { margin-bottom: 10px; }
.detalles { margin-top: 15px; }
table { width: 100%; border-collapse: collapse; margin-top: 10px; }
th, td { border: 1px solid #000; padding: 8px; text-align: left; }
.firmas { margin-top: 60px; text-align: center; }
</style>
<div class="encabezado">
    <img src="../../assets/img/logo_empresa.jpg" width="150" class="logo">
    <h2>Comprobante de Asignación de Material</h2>
</div>
<div class="detalles">
    <p><strong>Pedido ID:</strong> ' . htmlspecialchars($pedido_id) . '</p>
    <p><strong>Técnico:</strong> ' . htmlspecialchars($tecnico) . '</p>
    <p><strong>Asignado por:</strong> ' . htmlspecialchars($usuario) . '</p>
</div>
<table>
    <thead>
        <tr>
            <th style="width: 10%;">#</th>
            <th>Descripción</th>
            <th style="width: 20%; text-align: center;">Cantidad</th>
        </tr>
    </thead>
    <tbody>';

$num = 1;
foreach ($materiales as $row) {
    $html .= '<tr>
                <td>' . $num++ . '</td>
                <td>' . htmlspecialchars($row['descripcion']) . '</td>
                <td style="text-align: center;">' . htmlspecialchars($row['cantidad']) . '</td>
              </tr>';
}

$html .= '</tbody>
</table>
<div class="firmas">
    <p>_______________________________________</p>
    <p>Firma del Técnico</p>
    <br><br>
    <p>_______________________________________</p>
    <p>Firma del Almacenista</p>
</div>';

// Generar PDF
$mpdf = new \Mpdf\Mpdf();
$mpdf->WriteHTML($html);
$mpdf->Output('firma_' . $tecnico . '_' . $pedido_id . '.pdf', 'I');
