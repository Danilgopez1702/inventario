<?php
include "../../header/header.php";

require_once '../../base_datos/conexion/conexion.php'; // Ajusta si tu conexión está en otro lugar

$sql = "SELECT `id_inventario`, `descripcion_inventario`, `existencia_inventario`, `stock_inventario`, `img_inventario` FROM inventario";
$result = $conexion->query($sql);

$sql_user = "SELECT `nombre_user` FROM `user` WHERE `tipo_user` = 'tecnico'";
$result_user = $conexion->query($sql_user);

?>

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-primary mb-0">Asignación de Materiales</h4>
        <button id="btnFinalizar" class="btn btn-success btn-lg rounded-pill shadow-sm">Finalizar pedido</button>
    </div>

    <div class="card shadow-sm rounded-4 border-0 mb-4">
        <div class="card-body">
            <h5 class="text-primary font-weight-bold mb-3">Seleccionar técnico</h5>
            <select class="form-control rounded-pill w-50" id="tecnico">
                <option selected disabled>Elige un técnico</option>
                <?php
                while ($row_user = $result_user->fetch_assoc()):
                ?>
                    <option><?php echo $row_user['nombre_user'] ?></option>
                <?php endwhile; ?>
            </select>
        </div>
    </div>

    <!-- Materiales Asignados Mejorado -->
    <div class="card shadow-sm rounded-4 border-0 mb-4">
        <div class="card-body">
            <h5 class="text-success font-weight-bold mb-3">Materiales asignados</h5>
            <ul id="materialesAsignados" class="list-group border-0">
                <li class="list-group-item border-0 p-2 text-muted">Aún no has asignado materiales</li>
            </ul>
        </div>
    </div>

    <div class="card shadow-sm rounded-4 border-0 mb-4">
        <div class="card-body">
            <h5 class="text-primary font-weight-bold mb-3">Inventario disponible</h5>
            <div class="table-responsive rounded-4">
                <table class="table table-borderless" id="tablaInventario">
                    <thead class="border-bottom">
                        <tr>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Disponible</th>
                            <th>Cantidad</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $result->fetch_assoc()):
                            $img = "../../uploads/" . $row['img_inventario'];
                        ?>
                            <tr>
                                <td>
                                    <img src="<?php echo $img ?>" class="logo-img" class="preview-img">
                                </td>
                                <td><?= htmlspecialchars($row['descripcion_inventario']) ?></td>
                                <td><?= htmlspecialchars($row['existencia_inventario']) ?></td>
                                <td><input type="number" min="0" class="form-control rounded-pill w-75 d-inline"></td>
                                <td>
                                    <button
                                        type="button"
                                        class="btn btn-sm btn-outline-primary rounded-pill"
                                        data-id="<?= $row['id_inventario'] ?>"
                                        onclick="asignarMaterial(this)">
                                        Agregar
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
    .rounded-4 {
        border-radius: 1rem;
    }

    .logo-img {
        width: 110px;
        height: 100px;
        object-fit: cover;
        border-radius: 50%;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        border-radius: .5rem !important;
    }

    .asignado-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        padding: 0.5rem;
        border-radius: 1rem;
        background: #f8f9fa;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
    }

    .asignado-item img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 0.5rem;
    }

    .asignado-item .descripcion {
        flex: 1;
    }

    .asignado-item input {
        width: 70px;
    }
</style>

<script src="https://cdn.datatables.net/v/bs4/dt-1.10.25/datatables.min.js"></script>
<script src="../../js/asignacion.js"></script>

<?php
include "../../header/footer.php";
?>