<?php
ob_clean();
header('Content-Type: application/json');
require_once '../config.php';

if (!function_exists('isLogged') || !isLogged()) {
    echo json_encode(['success' => false, 'error' => 'No has iniciado sesión']);
    exit;
}

$user_id = $_SESSION['user_id'];
$producto_id = $_POST['producto_id'] ?? '';
$pedido_id = intval($_POST['pedido_id'] ?? 0);
$valoracion = intval($_POST['valoracion'] ?? 0);

if ($valoracion != 1 && $valoracion != -1) {
    echo json_encode(['success' => false, 'error' => 'Valoración inválida']);
    exit;
}

// Verificar que el pedido pertenezca al usuario (usando id_pedido)
$check = $conn->prepare("SELECT id_pedido FROM pedidos WHERE id_pedido = ? AND id_usuario = ?");
if (!$check) {
    echo json_encode(['success' => false, 'error' => 'Error prepare: ' . $conn->error]);
    exit;
}
$check->bind_param("ii", $pedido_id, $user_id);
$check->execute();
$check->store_result();
if ($check->num_rows == 0) {
    echo json_encode(['success' => false, 'error' => 'No tienes permiso para valorar este pedido']);
    exit;
}
$check->close();

$stmt = $conn->prepare("INSERT INTO valoraciones (id_usuario, id_producto, pedido_id, valoracion) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE valoracion = ?");
if (!$stmt) {
    echo json_encode(['success' => false, 'error' => 'Error prepare insert: ' . $conn->error]);
    exit;
}
$stmt->bind_param("isiii", $user_id, $producto_id, $pedido_id, $valoracion, $valoracion);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
$stmt->close();
?>