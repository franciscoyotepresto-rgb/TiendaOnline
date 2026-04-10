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
$comentario = trim($_POST['comentario'] ?? '');

if (empty($comentario)) {
    echo json_encode(['success' => false, 'error' => 'El comentario no puede estar vacío']);
    exit;
}

// Verificar propiedad del pedido
$check = $conn->prepare("SELECT id_pedido FROM pedidos WHERE id_pedido = ? AND id_usuario = ?");
if (!$check) {
    echo json_encode(['success' => false, 'error' => 'Error prepare: ' . $conn->error]);
    exit;
}
$check->bind_param("ii", $pedido_id, $user_id);
$check->execute();
$check->store_result();
if ($check->num_rows == 0) {
    echo json_encode(['success' => false, 'error' => 'No tienes permiso para comentar este pedido']);
    exit;
}
$check->close();

$delete = $conn->prepare("DELETE FROM resenas WHERE id_usuario = ? AND id_producto = ? AND pedido_id = ?");
$delete->bind_param("isi", $user_id, $producto_id, $pedido_id);
$delete->execute();

$stmt = $conn->prepare("INSERT INTO resenas (id_usuario, id_producto, pedido_id, comentario) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isis", $user_id, $producto_id, $pedido_id, $comentario);
if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
}
$stmt->close();
?>