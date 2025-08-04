<?php
require_once '../conexion/conexion.php';

$request = $_REQUEST;
$columns = ['mensaje_historico', 'fecha_historico'];

$search = $request['search']['value'];
$order_column = $columns[$request['order'][0]['column']];
$order_dir = $request['order'][0]['dir'];
$start = $request['start'];
$length = $request['length'];

// Total de registros
$totalData = $conexion->query("SELECT COUNT(*) as total FROM historico")->fetch_assoc()['total'];

// Filtrar si hay búsqueda
$where = "";
if (!empty($search)) {
    $search = $conexion->real_escape_string($search);
    $where = " WHERE mensaje_historico LIKE '%$search%' OR fecha_historico LIKE '%$search%'";
}

$sql = "SELECT mensaje_historico, fecha_historico FROM historico $where ORDER BY $order_column $order_dir LIMIT $start, $length";
$query = $conexion->query($sql);

// Total filtrado
$totalFiltered = $conexion->query("SELECT COUNT(*) as total FROM historico $where")->fetch_assoc()['total'];

$data = [];
while ($row = $query->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode([
    "draw" => intval($request['draw']),
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);
