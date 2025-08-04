<?php
$metodo = 'AES-256-CBC';
$secretKey = 'xY7p2W9sL0rMd4eVzBt1fHbK3nQgJ5Tc';
$secretIv = '1b2d3f4h5j6k7m8n';
$password = 'Prueba11';

$encrypted = openssl_encrypt(
    $password,
    $metodo,
    $secretKey,
    0,
    substr(hash('sha256', $secretIv), 0, 16)
);
echo base64_encode($encrypted);
?>
