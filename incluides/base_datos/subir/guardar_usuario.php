<?php
require_once '../conexion/conexion.php';
session_start();

$nombre = $_POST['nombre_user'];
$rol = $_POST['rol_user'];
$estado = $_POST['estado_user'];
$pass = $_POST['pass_user'];

$metodo = 'AES-256-CBC';
$secretKey = 'xY7p2W9sL0rMd4eVzBt1fHbK3nQgJ5Tc';
$secretIv = '1b2d3f4h5j6k7m8n';

$encrypted = openssl_encrypt(
    $pass,
    $metodo,
    $secretKey,
    0,
    substr(hash('sha256', $secretIv), 0, 16)
);
$pasword = base64_encode($encrypted);

$up_user = mysqli_query($conexion,"INSERT INTO `user`( `nombre_user`, `tipo_user`, `pass_user`, `estado_user`) VALUES ('$nombre', '$rol', '$pasword', '$estado')");

$usuario = $_SESSION['nombre'] ?? 'Sistema';
$mensaje = "El usuario $usuario agrego a $nombre con el rol de $rol en estado $estado.";
mysqli_query($conexion, "INSERT INTO historico (mensaje_historico) VALUES ('$mensaje')");

echo json_encode(["success" => true]);