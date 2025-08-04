<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
    <a class="sidebar-brand d-flex align-items-center" href="javascript:void(0);">
        <div>
            <img src="../../assets/img/logo_blanco.png" id="imagen" alt="Logo DigitalNet" />
            <h4 id="dn" style="display:none;">DN</h4>
        </div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item active">
        <a class="nav-link" href="../../dashboard/index/index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Principal</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- Ejemplo de menú Contrato -->
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseContrato">
            <i class="fas fa-fw fa-folder"></i>
            <span>Contrato</span>
        </a>
        <div id="collapseContrato" class="collapse">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="../../clientes/agregar/nuevo_prospecto.php">Nuevo Prospecto</a>
                <a class="collapse-item" href="../../clientes/agregar/nuevo_contrato.php">Nuevo Contrato</a>
                <a class="collapse-item" href="../../clientes/consultar/consultar_contrato.php?acomodo=99">Consultar</a>
                <a class="collapse-item" href="../../clientes/consultar/consultar_prospecto.php">Prospectos</a>
            </div>
        </div>
    </li>

    <!-- Ejemplo de menú OLT -->
    <li class="nav-item">
        <a class="nav-link" href="../../olt/ver_olt/olt.php">
            <i class="fas fa-fw fa-network-wired"></i>
            <span>OLT</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>
