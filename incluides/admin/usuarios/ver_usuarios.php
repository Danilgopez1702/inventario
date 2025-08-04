<?php
include "../../header/header.php";
include "../../modal/subir_admin/add_user.php";
include "../../modal/editar_admin/edit_user.php";
$us = $_GET['us'];
if ($us == 1) {
    $texto = "Gestión de Usuarios";
    $texto2 = "Nuevo Usuario";
} else if ($us == 2) {
    $texto = "Gestión de Tecnicos";
    $texto2 = "Nuevo Tecnico";
}

?>
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between mb-3">
        <h4 class="text-primary"><?php echo $texto ?></h4>
        <input type="hidden" class="form-control" id="us" name="us" value="<?php echo $us ?>" />
        <button class="btn btn-success rounded-pill" data-toggle="modal" data-target="#modalUsuario"><?php echo $texto2 ?></button>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <table class="table table-bordered table-hover" id="tablaUsuarios">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Rol</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody id="bodyUsuarios"></tbody>
            </table>
        </div>
    </div>
</div>

<style>
    .is-invalid {
        border: 1px solid #dc3545 !important;
    }

    .is-valid {
        border: 1px solid #28a745 !important;
    }
</style>


<?php include "../../header/footer.php"; ?>
<script src="../../js/usuarios.js"></script>