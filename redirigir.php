<?php
session_start();
echo $_SESSION['rol'];
    if($_SESSION['rol'] == "admin"){
        var_dump($_SESSION['rol']);
        header('location: incluides/admin/dashboard/dashboard.php');
    }else if($_SESSION['rol'] == "almecen"){
        var_dump($_SESSION['rol']);
        header('location: incluides/almacen/dashboard/dashboard.php');
    }else if($_SESSION['rol'] == "tecnico"){
        var_dump($_SESSION['rol']);
        header('location: incluides/tecnico/dashboard/dashboard.php');
    }
?>