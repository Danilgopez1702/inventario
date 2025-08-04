<?php
include "../../header/header.php";
include "../../modal/subir_admin/add_inventario.php";
include "../../modal/editar_admin/edit_inventario.php";
require_once '../../base_datos/conexion/conexion.php';

$sql = "SELECT `id_inventario`, `descripcion_inventario`, `existencia_inventario`, `stock_inventario`, `img_inventario` FROM inventario";
$result = $conexion->query($sql);
?>

<style>
    .preview-img {
        width: 130px;
        height: 85px;
        object-fit: cover;
        border-radius: 12px;
        box-shadow: 0 0 4px rgba(0, 0, 0, 0.1);
    }
</style>

<div class="container-fluid py-4">

    <!-- Encabezado con botón para agregar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="font-weight-bold text-primary mb-0">Inventario de Materiales</h4>
        <button class="btn btn-primary btn-lg rounded-pill shadow-sm" data-toggle="modal" data-target="#modalAgregar">
            <i class="fas fa-plus mr-2"></i>Agregar material
        </button>
    </div>

    <!-- Tabla de inventario -->
    <div class="card shadow-sm rounded-4 border-0">
        <div class="card-body">
            <div class="table-responsive rounded-4">
                <table class="table table-striped" id="tablaInventario">
                    <thead class="thead-light">
                        <tr>
                            <th>Imagen</th>
                            <th>Producto</th>
                            <th>Existencia</th>
                            <th>Stock mínimo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        while ($row = $result->fetch_assoc()):
                            $img = "../../uploads/" . $row['img_inventario'];
                        ?>
                            <tr>
                                <td><img src="<?php echo $img ?>" class="preview-img"></td>
                                <td><?= htmlspecialchars($row['descripcion_inventario']) ?></td>
                                <td><?= htmlspecialchars($row['existencia_inventario']) ?></td>
                                <td><?= htmlspecialchars($row['stock_inventario']) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-success rounded-pill mr-2" data-toggle="modal" data-target="#modalEditar" onclick="cargarEditar(<?= $row['id_inventario'] ?>, '<?= htmlspecialchars($row['descripcion_inventario']) ?>', <?= $row['existencia_inventario'] ?>, <?= $row['stock_inventario'] ?>, '<?= htmlspecialchars($row['img_inventario']) ?>')">
                                        <i class="fas fa-edit"></i>
                                    </button>
                                    <button class="btn btn-sm btn-outline-danger rounded-pill" onclick="eliminarMaterial(<?= $row['id_inventario'] ?>)">
                                        <i class="fas fa-trash"></i>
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
<script src="https://cdn.datatables.net/v/bs4/dt-1.10.25/datatables.min.js"></script>
<script src="../../js/ver_producto.js"></script>
<?php include "../../header/footer.php"; ?>