<?php
require_once 'config.php';

$producto_id = $_GET['producto_id'] ?? '';
if (empty($producto_id)) {
    echo json_encode(['error' => 'Falta producto']);
    exit;
}

// Obtener total de likes (valoracion = 1) y dislikes (valoracion = -1)
$likes = 0;
$dislikes = 0;
$stmt = $conn->prepare("SELECT valoracion, COUNT(*) as total FROM valoraciones WHERE id_producto = ? GROUP BY valoracion");
if ($stmt) {
    $stmt->bind_param("s", $producto_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        if ($row['valoracion'] == 1) $likes = $row['total'];
        elseif ($row['valoracion'] == -1) $dislikes = $row['total'];
    }
    $stmt->close();
}

// Obtener reseñas (comentarios) con nombre del usuario
$resenas = [];
$stmt = $conn->prepare("SELECT r.comentario, r.fecha, u.Nombre, u.ApellidoPaterno 
                        FROM resenas r 
                        JOIN usuarios u ON r.id_usuario = u.idUsuario 
                        WHERE r.id_producto = ? 
                        ORDER BY r.fecha DESC LIMIT 10");
if ($stmt) {
    $stmt->bind_param("s", $producto_id);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $resenas[] = [
            'comentario' => $row['comentario'],
            'fecha' => $row['fecha'],
            'usuario' => $row['Nombre'] . ' ' . $row['ApellidoPaterno']
        ];
    }
    $stmt->close();
}

header('Content-Type: application/json');
echo json_encode(['likes' => $likes, 'dislikes' => $dislikes, 'resenas' => $resenas]);
?>