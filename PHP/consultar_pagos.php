<?php
header('Content-Type: application/json');
require("ABRIR_CON.php");

$fechaInicio = $_POST['fechaInicio'] ?? null;
$fechaFin = $_POST['fechaFin'] ?? null;
$estado = $_POST['estado'] ?? '';
$pagina = isset($_POST['pagina']) ? (int)$_POST['pagina'] : 1;
$porPagina = 10;
$offset = ($pagina - 1) * $porPagina;

$filtros = "WHERE Respuesta_Mensaje != 'NA'";

$filtros = "WHERE Respuesta_Mensaje != 'NA'";

// Convertir formato 'd/m/Y H:i:s' a DATE real para comparar
if (!empty($fechaInicio)) {
    $fechaInicio = $conexion->real_escape_string($fechaInicio);
    $filtros .= " AND STR_TO_DATE(fecha_registro, '%d/%m/%Y %H:%i:%s') >= STR_TO_DATE('$fechaInicio', '%Y-%m-%d')";
}

if (!empty($fechaFin)) {
    $fechaFin = $conexion->real_escape_string($fechaFin);
    $filtros .= " AND STR_TO_DATE(fecha_registro, '%d/%m/%Y %H:%i:%s') <= STR_TO_DATE('$fechaFin', '%Y-%m-%d')";
}

if (!empty($estado)) {
    $estado = $conexion->real_escape_string($estado);
    $filtros .= " AND Respuesta_Mensaje = '$estado'";
}


// Contar total de registros
$totalConsulta = "SELECT COUNT(*) AS total FROM tbl_pagos_bc $filtros";
$totalResult = $conexion->query($totalConsulta);
$total = $totalResult ? $totalResult->fetch_assoc()['total'] : 0;
$totalPaginas = ceil($total / $porPagina);

// Consultar datos paginados
$query = "SELECT * FROM tbl_pagos_bc $filtros ORDER BY fecha_registro DESC LIMIT $porPagina OFFSET $offset";
$result = $conexion->query($query);

$datos = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $datos[] = [
            'id' => $row['id_registro'],
            'nombre' => $row['nombre'],
            'email' => $row['email'],
            'curso' => $row['curso'],
            'monto' => $row['monto'],
            'Respuesta_Mensaje' => $row['Respuesta_Mensaje'],
            'fecha' => $row['fecha_registro']
        ];
    }
}

require("CERRAR_CON.php");

echo json_encode([
    'data' => $datos,
    'total_paginas' => $totalPaginas,
    'pagina_actual' => $pagina
]);
