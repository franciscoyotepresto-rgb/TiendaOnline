<?php
require_once '../config.php';
requireAdmin();

$id = intval($_GET['id'] ?? 0);
if (!$id) {
    header('Location: pedidos.php');
    exit;
}

// Obtener datos del pedido
$pedido = $conn->query("
    SELECT p.*, fp.nombre AS forma_pago, me.nombre AS metodo_envio
    FROM pedidos p
    LEFT JOIN formas_pago fp ON p.id_forma_pago = fp.id_forma
    LEFT JOIN metodo_envio me ON p.id_metodo_envio = me.id_envio
    WHERE p.id_pedido = $id
")->fetch_assoc();

if (!$pedido) {
    header('Location: pedidos.php');
    exit;
}

// Obtener items del pedido
$items = $conn->query("
    SELECT i.*, p.descripcion
    FROM pedidos_items i
    JOIN productos p ON i.id_producto = p.id_producto
    WHERE i.id_pedido = $id
");

// Obtener el último estatus
$estado_actual = 'Sin definir';
$stmt = $conn->prepare("SELECT descripcion FROM estatus WHERE id_pedido = ? ORDER BY fecha DESC LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $estado_actual = $row['descripcion'];
}
$stmt->close();

$estados_posibles = ['Abierto', 'En preparación', 'En ruta', 'Entregado', 'Devuelto', 'Cerrado'];
?>

<?php include 'header_admin.php'; ?>

<div class="mb-8 flex items-center justify-between">
    <div>
        <a href="pedidos.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center mb-2">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Volver a pedidos
        </a>
        <h2 class="text-3xl font-bold text-gray-800">Detalle del Pedido #<?php echo $id; ?></h2>
    </div>
    <div class="text-right">
        <p class="text-sm text-gray-500 uppercase font-bold tracking-wider">Fecha de Compra</p>
        <p class="text-lg font-semibold text-gray-800"><?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-10">
    <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-2">Información del Cliente y Pago</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Nombre Completo</p>
                <p class="text-gray-800 font-medium mb-4"><?php echo htmlspecialchars($pedido['customer_name']); ?></p>
                
                <p class="text-xs font-bold text-gray-400 uppercase">Correo Electrónico</p>
                <p class="text-gray-800 font-medium mb-4"><?php echo htmlspecialchars($pedido['customer_email']); ?></p>
                
                <p class="text-xs font-bold text-gray-400 uppercase">Teléfono de contacto</p>
                <p class="text-gray-800 font-medium"><?php echo htmlspecialchars($pedido['customer_phone']); ?></p>
            </div>
            <div>
                <p class="text-xs font-bold text-gray-400 uppercase">Método de Pago</p>
                <p class="text-gray-800 font-medium mb-4">
                    <span class="inline-block bg-slate-100 px-2 py-1 rounded text-sm"><?php echo htmlspecialchars($pedido['forma_pago']); ?></span>
                </p>
                
                <p class="text-xs font-bold text-gray-400 uppercase">Método de Envío</p>
                <p class="text-gray-800 font-medium"><?php echo htmlspecialchars($pedido['metodo_envio']); ?></p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <h3 class="text-lg font-bold text-gray-800 mb-6 border-b pb-2">Estado del Pedido</h3>
        <div class="mb-6 text-center py-4 bg-slate-50 rounded-lg border border-dashed border-gray-300">
            <p class="text-xs font-bold text-gray-500 uppercase mb-1">Estatus Actual</p>
            <span id="estado_actual" class="text-xl font-black text-blue-600 uppercase tracking-tight">
                <?php echo htmlspecialchars($estado_actual); ?>
            </span>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 text-center">Actualizar Estatus</label>
                <select id="selector_estado" data-id-pedido="<?php echo $id; ?>" 
                        class="w-full bg-white border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5">
                    <?php foreach ($estados_posibles as $est): ?>
                        <option value="<?php echo $est; ?>" <?php echo ($est == $estado_actual) ? 'selected' : ''; ?>>
                            <?php echo $est; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <button id="btn_cambiar_estado" 
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 rounded-lg transition duration-200 shadow-md">
                Guardar Cambios
            </button>
            <div id="mensaje_estado" class="text-center text-sm font-medium mt-2 p-2 rounded hidden"></div>
        </div>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="p-6 border-b border-gray-100">
        <h3 class="text-lg font-bold text-gray-800">Productos en este pedido</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Producto</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Cantidad</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Precio Unitario</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php
                $total = 0;
                while ($item = $items->fetch_assoc()):
                    $subtotal = $item['cantidad'] * $item['precio_unitario'];
                    $total += $subtotal;
                ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($item['descripcion']); ?></div>
                        <div class="text-xs text-gray-400 font-mono uppercase">ID: <?php echo $item['id_producto']; ?></div>
                    </td>
                    <td class="px-6 py-4 text-center text-sm font-medium text-gray-700">
                        <?php echo $item['cantidad']; ?>
                    </td>
                    <td class="px-6 py-4 text-right text-sm text-gray-600">
                        $<?php echo number_format($item['precio_unitario'], 2); ?>
                    </td>
                    <td class="px-6 py-4 text-right text-sm font-bold text-gray-900">
                        $<?php echo number_format($subtotal, 2); ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
            <tfoot>
                <tr class="bg-slate-50/50">
                    <td colspan="3" class="px-6 py-5 text-right font-bold text-gray-500 uppercase text-xs tracking-widest">Total del Pedido</td>
                    <td class="px-6 py-5 text-right text-2xl font-black text-blue-600">
                        $<?php echo number_format($total, 2); ?>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<script src="../js/admin_pedido_detalle.js"></script>

<?php include 'footer_admin.php'; ?>