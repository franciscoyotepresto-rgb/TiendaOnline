<?php
require_once '../config.php';
requireCliente();

$user_id = $_SESSION['user_id'];
$pedidos = $conn->prepare("SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY fecha_pedido DESC");
$pedidos->bind_param("i", $user_id);
$pedidos->execute();
$result = $pedidos->get_result();
?>
<?php include 'header_cliente.php'; ?>

<h2>Mis Pedidos</h2>

<?php if ($result->num_rows == 0): ?>
    <p>No has realizado ningún pedido todavía.</p>
    <a href="../productos.php">Ver productos</a>
<?php else: ?>
    <table border="1" cellpadding="10">
        <tr>
            <th>N° Pedido</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Acciones</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $row['id_pedido']; ?></td>
            <td><?php echo $row['fecha_pedido']; ?></td>
            <td>$<?php echo number_format($row['total'], 2); ?></td>
            <td><a href="pedido_detalle.php?id=<?php echo $row['id_pedido']; ?>">Ver detalle</a></td>
        </tr>
        <?php endwhile; ?>
    </table>
<?php endif; ?>

<?php include 'footer_cliente.php'; ?>