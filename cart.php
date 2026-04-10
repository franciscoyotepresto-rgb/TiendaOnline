<?php
require_once 'config.php';

// Agregar producto al carrito
if (isset($_GET['add'])) {
    $id = $_GET['add'];
    carritoAgregar($id, 1);
    header('Location: cart.php');
    exit;
}

// Eliminar producto del carrito
if (isset($_GET['remove'])) {
    $id = $_GET['remove'];
    carritoEliminar($id);
    header('Location: cart.php');
    exit;
}

// Actualizar cantidades
if (isset($_POST['update'])) {
    foreach ($_POST['quantity'] as $id => $qty) {
        carritoActualizar($id, intval($qty));
    }
    header('Location: cart.php');
    exit;
}

// Vaciar carrito
if (isset($_GET['clear'])) {
    carritoVaciar();
    header('Location: cart.php');
    exit;
}

// Obtener items del carrito
$items = carritoObtener();

include 'header.php';
?>

<h2>Tu carrito</h2>
<?php if (empty($items)): ?>
    <p>El carrito está vacío.</p>
    <a href="productos.php">Seguir comprando</a>
<?php else: ?>
    <form method="post" action="cart.php">
        <table border="1" cellpadding="10">
            <tr>
                <th>Producto</th>
                <th>Precio</th>
                <th>Cantidad</th>
                <th>Subtotal</th>
                <th>Acción</th>
            </tr>
            <?php 
            $total = 0;
            foreach ($items as $id => $item): 
                $subtotal = $item['price'] * $item['quantity'];
                $total += $subtotal;
            ?>
            <tr>
                <td><?php echo htmlspecialchars($item['name']); ?></td>
                <td>$<?php echo number_format($item['price'], 2); ?></td>
                <td><input type="number" name="quantity[<?php echo htmlspecialchars($id); ?>]" value="<?php echo $item['quantity']; ?>" min="0" style="width:60px;"></td>
                <td>$<?php echo number_format($subtotal, 2); ?></td>
                <td><a href="cart.php?remove=<?php echo urlencode($id); ?>" onclick="return confirm('¿Eliminar?')">Eliminar</a></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="3" align="right"><strong>Total:</strong></td>
                <td><strong>$<?php echo number_format($total, 2); ?></strong></td>
                <td></td>
            </tr>
        </table>
        <p>
            <button type="submit" name="update">Actualizar cantidades</button>
            <a href="cart.php?clear=1" onclick="return confirm('¿Vaciar carrito?')">Vaciar carrito</a>
            <a href="checkout.php">Proceder al pago</a>
        </p>
    </form>
<?php endif; ?>

<?php include 'footer.php'; ?>