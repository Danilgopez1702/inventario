<?php
include "../../header/header.php";
require_once '../../base_datos/conexion/conexion.php';

$sql = "SELECT DISTINCT pedido_id, tecnico, DATE(fecha_autorizacion) as fecha, id_user
        FROM asignaciones_autorizadas
        ORDER BY fecha_autorizacion DESC";
$result = $conexion->query($sql);
?>

<div class="container py-4">
    <h4 class="font-weight-bold text-success mb-0">Pedidos Autorizados</h4>
    <hr>

    <div class="mb-3">
        <input type="text" id="buscadorPedidos" class="form-control" placeholder="Buscar por técnico, fecha o pedido...">
    </div>

    <div class="accordion" id="acordeonAutorizados">
        <?php
        $i = 0;
        while ($row = $result->fetch_assoc()):
            $pedido_id = $row['pedido_id'];
            $tecnico = $row['tecnico'];
            $fecha = $row['fecha'];

            $detalleSql = "SELECT descripcion, cantidad FROM asignaciones_autorizadas WHERE pedido_id = ?";
            $stmt = $conexion->prepare($detalleSql);
            $stmt->bind_param("s", $pedido_id);
            $stmt->execute();
            $detalleResult = $stmt->get_result();
        ?>
            <div class="accordion-item mb-2">
                <h2 class="accordion-header" id="heading<?= $i ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $i ?>" aria-expanded="false" aria-controls="collapse<?= $i ?>">
                        <strong><?= htmlspecialchars($tecnico) ?></strong> - <?= htmlspecialchars($fecha) ?> (Pedido: <?= htmlspecialchars($pedido_id) ?>)
                    </button>
                </h2>
                <div id="collapse<?= $i ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $i ?>" data-bs-parent="#acordeonAutorizados">
                    <div class="accordion-body">
                        <ul class="list-group mb-3">
                            <?php while ($detalle = $detalleResult->fetch_assoc()): ?>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span><?= htmlspecialchars($detalle['descripcion']) ?></span>
                                    <span class="badge bg-primary rounded-pill"><?= $detalle['cantidad'] ?></span>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                        <a href="../autorizacion_material/generar_firma_pdf.php?pedido_id=<?= urlencode($pedido_id) ?>" class="btn btn-outline-success btn-sm rounded-pill" target="_blank">
                            Generar PDF
                        </a>
                    </div>
                </div>
            </div>
        <?php
            $i++;
        endwhile;
        ?>
    </div>
</div>

<script>
    document.getElementById('buscadorPedidos').addEventListener('input', function() {
        const filtro = this.value.toLowerCase();
        const items = document.querySelectorAll('#acordeonAutorizados .accordion-item');

        items.forEach(item => {
            const texto = item.textContent.toLowerCase();
            if (texto.includes(filtro)) {
                item.style.display = '';
            } else {
                item.style.display = 'none';
            }
        });
    });
</script>

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<?php
include "../../header/footer.php";
?>