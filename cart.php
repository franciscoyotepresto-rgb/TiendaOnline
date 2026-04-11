<?php
require_once 'config.php';

// Agregar producto al carrito (Viene desde productos.php)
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

<div class="max-w-5xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h2 class="text-3xl font-black text-slate-800">Tu Carrito</h2>
        <a href="productos.php" class="text-blue-600 font-bold hover:underline flex items-center">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Seguir comprando
        </a>
    </div>

    <?php if (empty($items)): ?>
        <div class="bg-white rounded-3xl p-16 text-center border border-slate-100 shadow-sm">
            <div class="text-6xl mb-4">🛒</div>
            <h3 class="text-xl font-bold text-slate-800">El carrito está vacío</h3>
            <p class="text-slate-500 mt-2 mb-8">Parece que aún no has añadido materiales a tu lista.</p>
            <a href="productos.php" class="bg-blue-600 text-white px-8 py-3 rounded-xl font-bold hover:bg-blue-700 transition shadow-lg shadow-blue-100">
                Ver Catálogo
            </a>
        </div>
    <?php else: ?>
        <form method="post" action="cart.php" class="space-y-6">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100">
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest">Producto</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Precio</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center">Cantidad</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-right">Subtotal</th>
                            <th class="px-6 py-4 text-xs font-black text-slate-400 uppercase tracking-widest text-center"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <?php 
                        $total = 0;
                        foreach ($items as $id => $item): 
                            $subtotal = $item['price'] * $item['quantity'];
                            $total += $subtotal;
                            // Asumimos que guardas la imagen en el array del carrito o la consultas
                            $img = isset($item['image']) ? $item['image'] : 'default.jpg';
                        ?>
                        <tr class="hover:bg-slate-50/50 transition">
                            <td class="px-6 py-6">
                                <div class="flex items-center">
                                    <div class="font-bold text-slate-800"><?php echo htmlspecialchars($item['name']); ?></div>
                                </div>
                            </td>
                            <td class="px-6 py-6 text-center font-medium text-slate-600">
                                $<?php echo number_format($item['price'], 2); ?>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <input type="number" name="quantity[<?php echo htmlspecialchars($id); ?>]" 
                                       value="<?php echo $item['quantity']; ?>" min="0" 
                                       class="w-20 px-3 py-2 bg-slate-100 border-none rounded-lg text-center font-bold text-slate-700 focus:ring-2 focus:ring-blue-500 outline-none">
                            </td>
                            <td class="px-6 py-6 text-right font-black text-slate-900">
                                $<?php echo number_format($subtotal, 2); ?>
                            </td>
                            <td class="px-6 py-6 text-center">
                                <a href="cart.php?remove=<?php echo urlencode($id); ?>" 
                                   class="text-slate-300 hover:text-red-500 transition" 
                                   onclick="return confirm('¿Eliminar este producto?')">
                                    <svg class="w-5 h-5 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <div class="flex flex-col md:flex-row justify-between items-center gap-6 bg-slate-900 rounded-3xl p-8 text-white shadow-xl">
                <div>
                    <button type="submit" name="update" class="text-sm font-bold text-slate-400 hover:text-white transition uppercase tracking-widest border-b border-slate-700 pb-1">
                        Actualizar Cantidades
                    </button>
                    <a href="cart.php?clear=1" class="ml-6 text-sm font-bold text-red-400 hover:text-red-300 transition uppercase tracking-widest border-b border-red-900/50 pb-1" onclick="return confirm('¿Vaciar todo el carrito?')">
                        Vaciar Carrito
                    </a>
                </div>
                
                <div class="flex items-center gap-8">
                    <div class="text-right">
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-widest">Total a pagar</p>
                        <p class="text-4xl font-black">$<?php echo number_format($total, 2); ?></p>
                    </div>
                    <a href="checkout.php" class="bg-blue-600 hover:bg-blue-700 text-white px-10 py-4 rounded-2xl font-black transition-all transform hover:scale-105 shadow-lg shadow-blue-900/20">
                        FINALIZAR COMPRA
                    </a>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<?php include 'footer.php'; ?>