<?php
session_start();
require_once '../conexion/conexion.php';
$id = $_POST['id_user'];

$con_user = mysqli_query($conexion,"SELECT `nombre_user` FROM `user` WHERE `id_user` = '$id'");
$ext_user = mysqli_fetch_assoc($con_user);


$mensaje = 'El usuario ' . $_SESSION['nombre'] . ' elimino al usuario: ' . $ext_user['nombre_user'] .'.';

$historico = mysqli_query($conexion, "INSERT INTO `historico`(`mensaje_historico`) VALUES ('$mensaje')");

$conexion->query("DELETE FROM user WHERE id_user = $id");

echo json_encode(["success" => true]);