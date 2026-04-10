<?php
require_once '../config.php';
requireAdmin();

// Obtener filtro de búsqueda
$buscar = isset($_POST['buscar']) ? trim($_POST['buscar']) : '';

// Construir consulta con filtro
$sql = "SELECT p.id_producto, p.descripcion, c.descripcion AS categoria, u.n_corto AS unidad, m.nombre AS marca, p.precio, p.existencia, p.porcentaje_iva
        FROM productos p 
        JOIN categorias c ON p.id_categoria = c.id_categoria 
        JOIN unidades u ON p.id_unidad = u.id_unidad
        JOIN marcas m ON p.id_marca = m.id_marca";

$params = [];
$types = "";

if (!empty($buscar)) {
    $sql .= " WHERE p.id_producto LIKE ? OR p.descripcion LIKE ? OR p.marca LIKE ? OR p.especificaciones LIKE ?";
    $like = "%$buscar%";
    $params = [$like, $like, $like, $like];
    $types = "ssss";
}

$sql .= " ORDER BY p.id_producto";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Nombre del archivo
$filename = "productos_" . date('Ymd_His') . ".xls";

// Cabeceras para forzar descarga
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");

// Abrir salida
$output = fopen('php://output', 'w');

// Escribir BOM para UTF-8 (permite acentos en Excel)
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF));

// Encabezados
fputcsv($output, ['Código', 'Descripción', 'Categoría', 'Unidad', 'Marca', 'Precio', 'Existencia', 'IVA %'], "\t");

// Datos
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id_producto'],
        $row['descripcion'],
        $row['categoria'],
        $row['unidad'],
        $row['marca'],
        number_format($row['precio'], 2),
        $row['existencia'],
        $row['porcentaje_iva'] . '%'
    ], "\t");
}

fclose($output);
exit;