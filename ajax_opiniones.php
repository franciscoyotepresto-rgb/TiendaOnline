<?php
require_once 'config.php';

// Asegurar que el ID del producto no tenga espacios extras
$producto_id = isset($_GET['producto_id']) ? trim($_GET['producto_id']) : '';

if (empty($producto_id)) {
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Falta producto', 'likes' => 0, 'dislikes' => 0, 'resenas' => []]);
    exit;
}

$likes = 0;
$dislikes = 0;
$resenas = [];

// 1. Obtener total de valoraciones
$stmt = $conn->prepare("SELECT valoracion, COUNT(*) as total FROM valoraciones WHERE id_producto = ? GROUP BY valoracion");
if ($stmt) {
    $stmt->bind_param("s", $producto_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        if ($row['valoracion'] == 1) $likes = (int)$row['total'];
        elseif ($row['valoracion'] == -1) $dislikes = (int)$row['total'];
    }
    $stmt->close();
}

// 2. Obtener reseñas ajustado los nombres a minúsculas si es necesario
// Si tu tabla usa 'Nombre' con N mayúscula, déjalo así, pero suele ser 'nombre'
$stmt_res = $conn->prepare("SELECT r.comentario, r.fecha, u.nombre, u.apellido_paterno 
                            FROM resenas r 
                            JOIN usuarios u ON r.id_usuario = u.id_usuario 
                            WHERE r.id_producto = ? 
                            ORDER BY r.fecha DESC LIMIT 10");
if ($stmt_res) {
    $stmt_res->bind_param("s", $producto_id);
    $stmt_res->execute();
    $result_res = $stmt_res->get_result();
    while ($row = $result_res->fetch_assoc()) {
        $resenas[] = [
            'comentario' => htmlspecialchars($row['comentario']),
            'fecha' => date('d/m/Y', strtotime($row['fecha'])),
            'usuario' => $row['nombre'] . ' ' . $row['apellido_paterno']
        ];
    }
    $stmt_res->close();
}

header('Content-Type: application/json');
echo json_encode([
    'likes' => $likes, 
    'dislikes' => $dislikes, 
    'resenas' => $resenas
]);