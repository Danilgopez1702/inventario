<?php
include "../../header/header.php";
require_once '../../base_datos/conexion/conexion.php';

$result = $conexion->query("SELECT * FROM historico ORDER BY fecha_historico DESC");
?>

<div class="container py-4">
    <h4 class="text-primary mb-4">Historial de acciones</h4>
    <table id="tablaHistorico" class="table table-bordered table-striped">
        <thead class="thead-dark">
            <tr>
                <th>Mensaje</th>
                <th>Fecha</th>
            </tr>
        </thead>
    </table>

</div>
<script src="../../js/historico.js"></script>
<?php include "../../header/footer.php"; ?>