<?php
require_once '../config.php';
requireAdmin();

$result = $conn->query("
    SELECT p.*, u.Nombre, u.ApellidoPaterno, fp.nombre AS forma_pago, me.nombre AS metodo_envio,
        (SELECT descripcion FROM estatus WHERE id_pedido = p.id_pedido ORDER BY fecha DESC LIMIT 1) AS estado
    FROM pedidos p
    JOIN usuarios u ON p.id_usuario = u.idUsuario
    LEFT JOIN formas_pago fp ON p.id_forma_pago = fp.id_forma
    LEFT JOIN metodo_envio me ON p.id_metodo_envio = me.id_envio
    ORDER BY p.fecha_pedido DESC
");
?>

<?php include 'header_admin.php'; ?>

<div class="flex justify-between items-center mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Gestión de Pedidos</h2>
    <span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
        <?php echo $result->num_rows; ?> Registros
    </span>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Cliente</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Monto</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Fecha</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Método</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Estado</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php while ($row = $result->fetch_assoc()): 
                    // Lógica dinámica para los colores de los estados
                    $texto_estado = strtolower($row['estado'] ?: 'pendiente');
                    
                    switch ($texto_estado) {
                        case 'entregado':
                            $clases_badge = "bg-green-100 text-green-700 border-green-200";
                            break;
                        case 'en proceso':
                        case 'procesando':
                            $clases_badge = "bg-amber-100 text-amber-700 border-amber-200";
                            break;
                        case 'cancelado':
                            $clases_badge = "bg-red-100 text-red-700 border-red-200";
                            break;
                        default: // Pendiente o cualquier otro
                            $clases_badge = "bg-blue-100 text-blue-700 border-blue-200";
                            break;
                    }
                ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-medium text-gray-400">
                        #<?php echo $row['id_pedido']; ?>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm font-semibold text-gray-800">
                            <?php echo $row['customer_name'] ?: $row['Nombre'] . ' ' . $row['ApellidoPaterno']; ?>
                        </div>
                        <div class="text-xs text-gray-500 italic">
                            <?php echo $row['customer_email']; ?>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-sm font-bold text-gray-900">
                        $<?php echo number_format($row['total'], 2); ?>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-600">
                        <?php echo date('d/m/Y', strtotime($row['fecha_pedido'])); ?>
                    </td>
                    <td class="px-6 py-4">
                        <span class="text-[10px] font-bold px-2 py-0.5 bg-slate-100 text-slate-600 rounded border border-slate-200 uppercase">
                            <?php echo $row['forma_pago']; ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-block px-3 py-1 text-xs font-bold rounded-full border <?php echo $clases_badge; ?>">
                            <?php echo ucfirst($texto_estado); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="pedido_detalle.php?id=<?php echo $row['id_pedido']; ?>" 
                           class="inline-flex items-center px-3 py-1.5 border border-blue-600 text-blue-600 text-xs font-bold rounded-lg hover:bg-blue-600 hover:text-white transition-all">
                            Gestionar
                        </a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer_admin.php'; ?>