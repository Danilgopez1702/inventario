<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center" href="javascript:void(0);">
        <div class="d-flex align-items-center">
            <img src="../../assets/img/logo_blanco.png" class="logo-normal" alt="Logo completo">
            <img src="../../assets/img/logo_blanco_recortado.png" class="logo-collapsed" alt="Logo recortado">
            <h4 class="logo-dn">DN</h4>
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="../../admin/dashboard/dashboard.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Principal</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Productos -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/ver_inventario/lista_productos.php">
            <i class="fas fa-fw fa fa-clipboard"></i>
            <span>Productos</span>
        </a>
    </li>

    <!-- Asignar Materiales -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/asignar_material/asignacion.php">
            <i class="fas fa-fw fa fa-check-circle"></i>
            <span>Asignar Materiales</span>
        </a>
    </li>

    <!-- Autorizacion de Materiales -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/autorizacion_material/autorizacion.php">
        <i class="fas fa-fw fa-check-double"></i>
            <span>Autorizacion de Materiales</span>
        </a>
    </li>

    <!-- Historico de Pedidos -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/historico/pedidos_autorizados.php">
            <i class="fas fa-fw fa fa-table"></i>
            <span>Historico de Pedidos</span>
        </a>
    </li>

    <!-- Tecnicos -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/usuarios/ver_usuarios.php?us=2">
        <i class="fas fa-fw fa-user-astronaut"></i>
            <span>Tecnicos</span>
        </a>
    </li>

    <!-- Usuarios -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/usuarios/ver_usuarios.php?us=1">
            <i class="fas fa-fw fa fa-users"></i>
            <span>Usuarios</span>
        </a>
    </li>
    
    <!-- Log -->
    <li class="nav-item">
        <a class="nav-link" href="../../admin/historico/historico.php">
            <i class="fas fa-fw fa fa-tablet"></i>
            <span>Log</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>

<style>
    .sidebar.toggled .logo-normal {
        display: none;
    }

    .sidebar.toggled .logo-collapsed,
    .sidebar.toggled .logo-dn {
        display: inline-block;
    }

    .logo-collapsed {
        display: none;
        max-height: 40px;
        width: auto;
    }

    .logo-dn {
    display: none;
    color: white;
    font-size: 2.2rem;
    font-weight: bold;
    text-align: center;
    width: 100%;
}
</style>