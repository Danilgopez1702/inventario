<?php
include "../../header/header.php";
require_once '../../base_datos/conexion/conexion.php';

$sql = "SELECT DISTINCT at.tecnico, DATE(at.fecha_asignacion) AS fecha, at.id_user, at.pedido_id, u.nombre_user FROM asignacion_temporal at INNER JOIN user u ON at.id_user = u.id_user ORDER BY at.fecha_asignacion DESC;";
$result = $conexion->query($sql);
?>

<div class="container py-4">
    <h4 class="font-weight-bold text-primary mb-0">Pre-autorización de asignaciones</h4>
    <hr>
    <div class="accordion" id="acordeonAsignaciones">
        <?php
        $i = 0;
        while ($row = $result->fetch_assoc()):
            $tecnico = $row['tecnico'];
            $fecha = $row['fecha'];
            $pedido_id = $row['pedido_id'];

            $detalleSql = "SELECT at.cantidad, at.pedido_id, i.descripcion_inventario, i.img_inventario FROM asignacion_temporal at INNER JOIN inventario i ON at.id_inventario = i.id_inventario WHERE at.tecnico = ? AND DATE(at.fecha_asignacion) = ?";
            $stmt = $conexion->prepare($detalleSql);
            $stmt->bind_param("ss", $tecnico, $fecha);
            $stmt->execute();
            $detalleResult = $stmt->get_result();
        ?>
            <div class="accordion-item mb-2">
                <h2 class="accordion-header" id="heading<?= $i ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                        <strong><?= htmlspecialchars($row['tecnico']) ?></strong> - <?= htmlspecialchars($row['fecha']) ?> (Asignado por: <?= htmlspecialchars($row['nombre_user']) ?>)
                    </button>
                </h2>
                <div id="collapse<?= $i ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $i ?>" data-bs-parent="#acordeonAsignaciones">
                    <div class="accordion-body">
                        <div class="row">
                            <?php while ($detalle = $detalleResult->fetch_assoc()): ?>
                                <div class="col-md-6 mb-3 d-flex align-items-center">
                                    <img src="../../uploads/<?= $detalle['img_inventario'] ?>" class="me-3 rounded" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <strong><?= htmlspecialchars($detalle['descripcion_inventario']) ?></strong><br>
                                        Cantidad: <?= $detalle['cantidad'] ?>
                                    </div>
                                </div>
                            <?php endwhile; ?>
                        </div>
                        <div class="mt-3">
                            <button onclick="autorizarYRedirigir('<?= $row['pedido_id'] ?>', '<?= urlencode($row['tecnico']) ?>', '<?= $row['fecha'] ?>')" class="btn btn-success btn-sm rounded-pill">Confirmar</button>
                            <button onclick="eliminarAsignacion('<?= $row['tecnico'] ?>', '<?= $row['fecha'] ?>', '<?= $row['pedido_id'] ?>')" class="btn btn-danger btn-sm rounded-pill">Eliminar</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php
            $i++;
        endwhile;
        ?>
    </div>
</div>

<!-- Bootstrap 5 Accordion Requirements -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="../../js/autorizacion.js"></script>

<?php
include "../../header/footer.php";
?>