<?php
require_once 'config.php';
requireAdmin(); // Solo admin puede acceder

// Obtener pedidos con nombre de usuario si existe
$orders = $conn->query("
    SELECT o.*, u.email as user_email 
    FROM orders o 
    LEFT JOIN users u ON o.user_id = u.id 
    ORDER BY o.order_date DESC
");
?>
<?php include 'header.php'; ?>

<h2>Panel de Administración - Pedidos</h2>
<table border="1" cellpadding="10">
    <tr>
        <th>ID Pedido</th>
        <th>Usuario</th>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th>
        <th>Total</th>
        <th>Fecha</th>
        <th>Acciones</th>
    </tr>
    <?php while ($row = $orders->fetch_assoc()): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['user_email'] ?: 'Visitante'; ?></td>
        <td><?php echo htmlspecialchars($row['customer_name']); ?></td>
        <td><?php echo htmlspecialchars($row['customer_email']); ?></td>
        <td><?php echo htmlspecialchars($row['customer_phone']); ?></td>
        <td>$<?php echo number_format($row['total'], 2); ?></td>
        <td><?php echo $row['order_date']; ?></td>
        <td><a href="order_detail.php?id=<?php echo $row['id']; ?>">Ver detalles</a></td>
    </tr>
    <?php endwhile; ?>
</table>

<?php include 'footer.php'; ?>