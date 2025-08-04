<?php
include "../../header/header.php";
require_once '../../base_datos/conexion/conexion.php';

// Ejemplo de estadísticas (ajusta según tu base de datos)
$totalUsuarios = $conexion->query("SELECT COUNT(*) FROM user WHERE `tipo_user` = 'admin' or `tipo_user` = 'almacen'")->fetch_row()[0];
$totalTecnicos = $conexion->query("SELECT COUNT(*) FROM user WHERE `tipo_user` = 'tecnico'")->fetch_row()[0];
$totalMateriales = $conexion->query("SELECT COUNT(*) FROM inventario")->fetch_row()[0];
$pendientes = $conexion->query("SELECT COUNT(*) FROM asignacion_temporal")->fetch_row()[0];
?>

<div class="container py-4">
    <h3 class="mb-4 text-primary font-weight-bold">Dashboard</h3>

    <div class="row">
        <!-- Usuarios -->
        <div class="col-md-3 mb-4">
            <a href="../usuarios/ver_usuarios.php?us=1" class="dashboard-link">
                <div class="card border-0 shadow-sm rounded-4 bg-white">
                    <div class="card-body text-center">
                        <h1 class="text-primary"><i class="fas fa-users"></i></h1>
                        <h4><?= $totalUsuarios ?></h4>
                        <p class="text-muted mb-0">Usuarios registrados</p>
                    </div>
                </div>
        </div>

        <!-- Tecnicos -->
        <div class="col-md-3 mb-4">
        <a href="../usuarios/ver_usuarios.php?us=2" class="dashboard-link">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body text-center">
                    <h1 class="text-primary"><i class="fas fa-fw fa-user-astronaut"></i></h1>
                    <h4><?= $totalTecnicos ?></h4>
                    <p class="text-muted mb-0">Tecnicos registrados</p>
                </div>
            </div>
        </div>

        <!-- Materiales -->
        <div class="col-md-3 mb-4">
        <a href="../ver_inventario/lista_productos.php" class="dashboard-link">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body text-center">
                    <h1 class="text-success"><i class="fas fa-boxes"></i></h1>
                    <h4><?= $totalMateriales ?></h4>
                    <p class="text-muted mb-0">Materiales en inventario</p>
                </div>
            </div>
        </div>

        <!-- Pendientes -->
        <div class="col-md-3 mb-4">
        <a href="../autorizacion_material/autorizacion.php" class="dashboard-link">
            <div class="card border-0 shadow-sm rounded-4 bg-white">
                <div class="card-body text-center">
                    <h1 class="text-danger"><i class="fas fa-tasks"></i></h1>
                    <h4><?= $pendientes ?></h4>
                    <p class="text-muted mb-0">Asignaciones pendientes</p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .card {
        transition: transform 0.2s ease-in-out;
    }

    .card:hover {
        transform: scale(1.03);
    }

    h1 {
        font-size: 2.5rem;
    }

    .dashboard-link {
        text-decoration: none;
        transition: transform 0.2s ease-in-out;
        display: block;
        cursor: pointer;
    }

    .dashboard-link .card {
        transition: transform 0.25s ease, box-shadow 0.25s ease;
        cursor: pointer;
    }

    .dashboard-link:hover .card {
        transform: scale(1.03);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .dashboard-link .card-body h4,
    .dashboard-link .card-body p {
        color: inherit;
    }
</style>

<?php include "../../header/footer.php"; ?>