<?php
require_once '../config.php';
requireAdmin();

$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// --- Lógica de eliminación (Original) ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("SELECT COUNT(*) FROM pedidos_items WHERE id_producto = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->bind_result($count);
    $stmt->fetch();
    $stmt->close();

    if ($count > 0) {
        $_SESSION['mensaje'] = "No se puede eliminar: tiene pedidos asociados.";
        $_SESSION['mensaje_tipo'] = 'error';
    } else {
        $del = $conn->prepare("DELETE FROM productos WHERE id_producto = ?");
        $del->bind_param("s", $id);
        $del->execute();
        $_SESSION['mensaje'] = "Producto eliminado.";
        $_SESSION['mensaje_tipo'] = 'exito';
    }
    header('Location: productos.php');
    exit;
}

// --- Consulta con filtros ---
$sql = "SELECT p.*, c.descripcion as categoria, u.n_corto as unidad, m.nombre as marca_nombre 
        FROM productos p
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
        LEFT JOIN unidades u ON p.id_unidad = u.id_unidad
        LEFT JOIN marcas m ON p.id_marca = m.id_marca";

if ($buscar) {
    $sql .= " WHERE p.id_producto LIKE '%$buscar%' OR p.descripcion LIKE '%$buscar%'";
}
$sql .= " ORDER BY p.descripcion";
$result = $conn->query($sql);

include 'header_admin.php'; 
?>

<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Productos</h2>
        <p class="text-gray-500 text-sm">Gestión de inventario para <strong>Regiomecasa</strong></p>
    </div>
    <div class="flex flex-wrap gap-3">
        <a href="descargar_productos.php" class="inline-flex items-center justify-center bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 font-bold py-2.5 px-5 rounded-lg transition shadow-sm">
            <svg class="w-5 h-5 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
            </svg>
            Descargar Catálogo
        </a>
        <a href="producto_form.php" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg transition shadow-md">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Nuevo Producto
        </a>
    </div>
</div>

<div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-8">
    <form method="get" class="flex gap-2">
        <div class="relative flex-1">
            <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-gray-400">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </span>
            <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar); ?>" 
                   placeholder="Buscar por código o nombre del material..."
                   class="w-full pl-10 pr-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
        </div>
        <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded-lg font-bold hover:bg-slate-900 transition">Filtrar</button>
        <?php if($buscar): ?>
            <a href="productos.php" class="bg-gray-100 text-gray-600 px-4 py-2 rounded-lg hover:bg-gray-200 flex items-center">✕</a>
        <?php endif; ?>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Producto</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Categoría / Marca</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Stock</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Precio</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($result->num_rows == 0): ?>
                    <tr><td colspan="5" class="px-6 py-12 text-center text-gray-400 italic">No se encontraron productos en el inventario.</td></tr>
                <?php else: ?>
                    <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="text-sm font-bold text-gray-900"><?php echo htmlspecialchars($row['descripcion']); ?></div>
                            <div class="text-[11px] font-mono text-blue-500 font-semibold uppercase tracking-tighter"><?php echo $row['id_producto']; ?></div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-xs font-medium text-gray-700"><?php echo htmlspecialchars($row['categoria']); ?></div>
                            <div class="text-[10px] text-gray-400 uppercase font-bold"><?php echo htmlspecialchars($row['marca_nombre']); ?></div>
                        </td>
                        <td class="px-6 py-4 text-center">
                            <div class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold <?php echo ($row['existencia'] <= 5) ? 'bg-red-100 text-red-700' : 'bg-green-100 text-green-700'; ?>">
                                <?php echo $row['existencia']; ?> <span class="ml-1 font-normal opacity-70"><?php echo $row['unidad']; ?></span>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="text-sm font-black text-slate-800">$<?php echo number_format($row['precio'], 2); ?></div>
                            <div class="text-[9px] text-gray-400">IVA incl. <?php echo $row['porcentaje_iva']; ?>%</div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="producto_form.php?edit=<?php echo urlencode($row['id_producto']); ?>" class="p-2 bg-slate-50 border border-gray-200 rounded-lg hover:bg-blue-50 hover:text-blue-600 transition" title="Editar">✏️</a>
                                <a href="productos.php?delete=<?php echo urlencode($row['id_producto']); ?>" onclick="return confirm('¿Eliminar producto del sistema?')" class="p-2 bg-slate-50 border border-gray-200 rounded-lg hover:bg-red-50 hover:text-red-600 transition" title="Eliminar">🗑️</a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer_admin.php'; ?>