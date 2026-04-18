<?php
require_once '../config.php';
requireCliente();

$id_pedido = intval($_GET['id']);
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM pedidos WHERE id_pedido = ? AND id_usuario = ?");
$stmt->bind_param("ii", $id_pedido, $user_id);
$stmt->execute();
$pedido = $stmt->get_result()->fetch_assoc();

if (!$pedido) { header('Location: pedidos.php'); exit; }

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

include 'header_cliente.php';
?>

<div class="max-w-5xl mx-auto">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
        <div>
            <a href="pedidos.php" class="text-blue-600 text-xs font-black uppercase tracking-widest flex items-center mb-2 hover:underline">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7"></path></svg>
                Volver al historial
            </a>
            <h2 class="text-3xl font-black text-slate-800">Pedido #<?php echo $id_pedido; ?></h2>
            <p class="text-slate-400 font-medium">Realizado el <?php echo date('d/m/Y H:i', strtotime($pedido['fecha_pedido'])); ?></p>
        </div>
        <div class="bg-slate-900 text-white px-8 py-4 rounded-2xl shadow-xl shadow-slate-200">
            <p class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Total Pagado</p>
            <p class="text-3xl font-black">$<?php echo number_format($pedido['total'], 2); ?></p>
        </div>
    </div>

    <div class="space-y-4">
        <h3 class="text-sm font-black text-slate-400 uppercase tracking-widest ml-1">Materiales en este envío</h3>
        
        <?php while ($item = $result_items->fetch_assoc()): 
            $subtotal = $item['cantidad'] * $item['precio_unitario'];
        ?>
        <div class="bg-white rounded-3xl p-6 border border-slate-100 shadow-sm flex flex-col md:flex-row items-center gap-6 group">
            <div class="w-20 h-20 rounded-2xl bg-slate-50 flex-shrink-0 overflow-hidden">
                <img src="../images/<?php echo $item['imagen']; ?>" class="w-full h-full object-cover">
            </div>

            <div class="flex-grow text-center md:text-left">
                <p class="text-[10px] font-bold text-blue-600 uppercase tracking-tighter mb-1"><?php echo $item['id_producto']; ?></p>
                <h4 class="text-lg font-black text-slate-800 leading-tight"><?php echo htmlspecialchars($item['descripcion']); ?></h4>
                <p class="text-slate-400 text-sm font-medium mt-1">
                    <?php echo $item['cantidad'] . ' ' . $item['unidad']; ?> x $<?php echo number_format($item['precio_unitario'], 2); ?>
                </p>
            </div>

            <div class="text-center md:text-right">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Subtotal</p>
                <p class="text-xl font-black text-slate-900">$<?php echo number_format($subtotal, 2); ?></p>
            </div>

            <div class="flex items-center gap-3 border-t md:border-t-0 md:border-l border-slate-100 pt-4 md:pt-0 md:pl-6">
                <div class="flex bg-slate-50 rounded-xl p-1 valoracion-cell" data-producto="<?php echo $item['id_producto']; ?>" data-pedido="<?php echo $id_pedido; ?>">
                    <?php
                    $mi_val = $item['mi_valoracion'];
                    $btn_base = "p-2 rounded-lg transition-all duration-300 ";
                    ?>
                    <button class="like-btn <?php echo $btn_base; ?> <?php echo ($mi_val == 1) ? 'bg-blue-600 text-white shadow-lg shadow-blue-200' : 'text-slate-400 hover:text-blue-600'; ?>" data-valor="1">👍</button>
                    <button class="dislike-btn <?php echo $btn_base; ?> <?php echo ($mi_val == -1) ? 'bg-red-500 text-white shadow-lg shadow-red-200' : 'text-slate-400 hover:text-red-500'; ?>" data-valor="-1">👎</button>
                </div>

                <?php if ($item['mi_resena']): ?>
                    <button class="ver-resena p-3 bg-slate-100 text-slate-600 rounded-xl hover:bg-slate-200 transition" data-resena="<?php echo htmlspecialchars($item['mi_resena']); ?>" title="Ver mi reseña">💬</button>
                <?php else: ?>
                    <button class="comentar-btn px-4 py-3 bg-slate-900 text-white text-xs font-black rounded-xl hover:bg-blue-600 transition uppercase tracking-widest" data-producto="<?php echo $item['id_producto']; ?>" data-pedido="<?php echo $id_pedido; ?>">Opinar</button>
                <?php endif; ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<div id="modalResena" class="fixed inset-0 z-[100] hidden flex items-center justify-center p-4">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" onclick="cerrarModalResena()"></div>
    <div class="bg-white rounded-[2rem] w-full max-w-lg relative z-10 shadow-2xl overflow-hidden">
        <div class="p-8">
            <h3 class="text-2xl font-black text-slate-800 mb-2">Escribir reseña</h3>
            <p class="text-slate-500 text-sm mb-6">Comparte tu experiencia con este material para ayudar a otros clientes.</p>
            
            <textarea id="textoResena" rows="5" 
                      class="w-full bg-slate-50 border border-slate-100 rounded-2xl p-4 text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none transition-all" 
                      placeholder="¿Cómo fue la calidad del acero? ¿Llegó en buen estado?..."></textarea>
            
            <div class="flex gap-3 mt-8">
                <button onclick="cerrarModalResena()" id="close-resena" class="flex-1 py-4 bg-slate-100 text-slate-500 font-bold rounded-2xl hover:bg-slate-200 transition">Cancelar</button>
                <button id="guardarResenaBtn" class="flex-1 py-4 bg-blue-600 text-white font-black rounded-2xl hover:bg-blue-700 transition shadow-lg shadow-blue-100">Guardar reseña</button>
            </div>
        </div>
    </div>
</div>

<script src="../js/pedido_detalle.js"></script>
<script>
    // Función simple para manejar el modal si no quieres cambiar todo el pedido_detalle.js
    function cerrarModalResena() {
        document.getElementById('modalResena').classList.add('hidden');
    }
</script>
<?php include 'footer_cliente.php'; ?>