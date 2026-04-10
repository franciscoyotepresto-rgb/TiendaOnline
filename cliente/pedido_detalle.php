<?php
require_once '../config.php';
requireCliente();

$id_pedido = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

// Verificar que el pedido pertenezca al cliente
$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id_pedido = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_pedido, $user_id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();
if (!$pedido) {
    header('Location: pedidos.php');
    exit;
}

// Obtener items del pedido con datos del producto y valoraciones/reseñas existentes
$items = $conn->prepare("
    SELECT i.*, p.descripcion, p.imagen, u.n_corto AS unidad,
           (SELECT valoracion FROM valoraciones WHERE id_usuario = ? AND id_producto = p.id_producto AND pedido_id = ?) as mi_valoracion,
           (SELECT comentario FROM resenas WHERE id_usuario = ? AND id_producto = p.id_producto AND pedido_id = ?) as mi_resena
    FROM pedidos_items i
    JOIN productos p ON i.id_producto = p.id_producto
    JOIN unidades u ON p.id_unidad = u.id_unidad
    WHERE i.id_pedido = ?
");
$items->bind_param("iiiii", $user_id, $id_pedido, $user_id, $id_pedido, $id_pedido);
$items->execute();
$result_items = $items->get_result();
?>
<?php include 'header_cliente.php'; ?>

<h2>Detalle del Pedido #<?php echo $id_pedido; ?></h2>
<p><strong>Fecha:</strong> <?php echo $pedido['fecha_pedido']; ?></p>
<p><strong>Total:</strong> $<?php echo number_format($pedido['total'], 2); ?></p>

<h3>Productos</h3>
<table border="1" cellpadding="10">
    <tr>
        <th>Producto</th>
        <th>Cantidad</th>
        <th>Precio unitario</th>
        <th>Subtotal</th>
        <th>Valoración</th>
        <th>Reseña</th>
    </tr>
    <?php while ($item = $result_items->fetch_assoc()): 
        $subtotal = $item['cantidad'] * $item['precio_unitario'];
    ?>
    <tr>
        <td><?php echo htmlspecialchars($item['descripcion'] . ' (' . $item['id_producto'] . ')'); ?></td>
        <td><?php echo $item['cantidad'] . ' ' . $item['unidad']; ?></td>
        <td>$<?php echo number_format($item['precio_unitario'], 2); ?></td>
        <td>$<?php echo number_format($subtotal, 2); ?></td>
        <td class="valoracion-cell" data-producto="<?php echo $item['id_producto']; ?>" data-pedido="<?php echo $id_pedido; ?>">
            <?php
            $mi_val = $item['mi_valoracion'];
            $like_class = ($mi_val == 1) ? 'active' : '';
            $dislike_class = ($mi_val == -1) ? 'active' : '';
            ?>
            <button class="like-btn <?php echo $like_class; ?>" data-valor="1">👍</button>
            <button class="dislike-btn <?php echo $dislike_class; ?>" data-valor="-1">👎</button>
        </td>
        <td>
            <?php if ($item['mi_resena']): ?>
                <button class="ver-resena" data-resena="<?php echo htmlspecialchars($item['mi_resena']); ?>">💬 Ver reseña</button>
            <?php else: ?>
                <button class="comentar-btn" data-producto="<?php echo $item['id_producto']; ?>" data-pedido="<?php echo $id_pedido; ?>">✏️ Comentar</button>
            <?php endif; ?>
        </td>
    </tr>
    <?php endwhile; ?>
</table>

<p><a href="pedidos.php">Volver a mis pedidos</a></p>

<!-- Ventana modal para escribir reseña -->
<div id="modalResena" class="modal-resena">
    <div class="modal-resena-content">
        <span class="close-resena">&times;</span>
        <h3>Escribir reseña</h3>
        <textarea id="textoResena" rows="5" cols="50" placeholder="Tu opinión sobre el producto..."></textarea>
        <br>
        <button id="guardarResenaBtn">Guardar reseña</button>
    </div>
</div>

<script src="../js/pedido_detalle.js"></script>
<?php include 'footer_cliente.php'; ?>