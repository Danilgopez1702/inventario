<?php
require_once '../conexion/conexion.php';
$us = $_GET['us'] ?? '';

if ($us == 1) {

    $res = $conexion->query("SELECT * FROM user WHERE `tipo_user` = 'admin' or `tipo_user` = 'almacen'");

}else if($us == 2){

    $res = $conexion->query("SELECT * FROM user WHERE `tipo_user` = 'tecnico'");

}

$usuarios = [];

while ($r = $res->fetch_assoc()) {
    $usuarios[] = $r;
}

echo json_encode($usuarios);
