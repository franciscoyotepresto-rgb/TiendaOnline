<?php
require_once '../config.php';
requireCliente();

$user_id = $_SESSION['user_id'];
$pedidos = $conn->prepare("SELECT * FROM pedidos WHERE id_usuario = ? ORDER BY fecha_pedido DESC");
$pedidos->bind_param("i", $user_id);
$pedidos->execute();
$result = $pedidos->get_result();

include 'header_cliente.php';
?>

<div class="max-w-5xl mx-auto">
    <div class="mb-8">
        <h2 class="text-3xl font-black text-slate-800">Mis Pedidos</h2>
        <p class="text-slate-500">Consulta el historial y estado de tus compras de materiales.</p>
    </div>

    <?php if ($result->num_rows == 0): ?>
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm">
            <div class="text-6xl mb-4">📦</div>
            <h3 class="text-xl font-bold text-slate-800">Aún no tienes pedidos</h3>
            <p class="text-slate-500 mt-2 mb-8">Cuando realices tu primera compra, aparecerá aquí.</p>
            <a href="../productos.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                Ir a la tienda
            </a>
        </div>
    <?php else: ?>
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100">
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">N° Pedido</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Fecha</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Total</th>
                        <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-5">
                            <span class="font-black text-slate-700">#<?php echo $row['id_pedido']; ?></span>
                        </td>
                        <td class="px-6 py-5 text-slate-600 font-medium">
                            <?php echo date('d/m/Y', strtotime($row['fecha_pedido'])); ?>
                        </td>
                        <td class="px-6 py-5 text-right font-black text-slate-900">
                            $<?php echo number_format($row['total'], 2); ?>
                        </td>
                        <td class="px-6 py-5 text-center">
                            <a href="pedido_detalle.php?id=<?php echo $row['id_pedido']; ?>" 
                               class="inline-flex items-center px-4 py-2 bg-slate-900 text-white text-xs font-bold rounded-lg hover:bg-blue-600 transition">
                                Ver Detalle
                                <svg class="w-3 h-3 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php include 'footer_cliente.php'; ?>