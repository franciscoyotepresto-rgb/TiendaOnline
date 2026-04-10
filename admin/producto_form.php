<?php
require_once '../config.php';
requireAdmin();

$edit = isset($_GET['edit']) ? $_GET['edit'] : null;
$producto = null;
if ($edit) {
    $stmt = $conn->prepare("SELECT * FROM productos WHERE id_producto = ?");
    $stmt->bind_param("s", $edit);
    $stmt->execute();
    $result = $stmt->get_result();
    $producto = $result->fetch_assoc();
}

// Obtener catálogos para los selects
$categorias = $conn->query("SELECT id_categoria, descripcion FROM categorias ORDER BY descripcion");
$unidades = $conn->query("SELECT id_unidad, nombre, n_corto FROM unidades ORDER BY nombre");
$marcas = $conn->query("SELECT id_marca, nombre FROM marcas ORDER BY nombre");
$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

}

include 'header_admin.php'; 
?>

<div class="max-w-5xl mx-auto">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <a href="productos.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center mb-2">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                Volver al inventario
            </a>
            <h2 class="text-3xl font-bold text-gray-800"><?php echo $edit ? 'Editar Producto' : 'Nuevo Producto'; ?></h2>
        </div>
    </div>

    <form method="post" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-2 space-y-6">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-4">Datos Generales</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Descripción del Producto *</label>
                        <input type="text" name="descripcion" value="<?php echo htmlspecialchars($producto['descripcion'] ?? ''); ?>" required
                               class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all font-medium">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Código Identificador (ID) *</label>
                        <input type="text" name="id_producto" value="<?php echo htmlspecialchars($producto['id_producto'] ?? ''); ?>" <?php echo $edit ? 'readonly' : 'required'; ?>
                               class="w-full px-4 py-3 <?php echo $edit ? 'bg-gray-100 cursor-not-allowed' : 'bg-slate-50'; ?> border border-gray-300 rounded-lg outline-none font-mono">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Marca</label>
                        <select name="id_marca" class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                            <?php while ($m = $marcas->fetch_assoc()): ?>
                                <option value="<?php echo $m['id_marca']; ?>" <?php echo (isset($producto) && $producto['id_marca'] == $m['id_marca']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($m['nombre']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-4">Categoría y Unidad</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Categoría</label>
                        <select name="id_categoria" class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                            <?php while ($c = $categorias->fetch_assoc()): ?>
                                <option value="<?php echo $c['id_categoria']; ?>" <?php echo (isset($producto) && $producto['id_categoria'] == $c['id_categoria']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($c['descripcion']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Unidad de Medida</label>
                        <select name="id_unidad" class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                            <?php while ($u = $unidades->fetch_assoc()): ?>
                                <option value="<?php echo $u['id_unidad']; ?>" <?php echo (isset($producto) && $producto['id_unidad'] == $u['id_unidad']) ? 'selected' : ''; ?>>
                                    <?php echo htmlspecialchars($u['nombre'] . ' ('.$u['n_corto'].')'); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-4">Especificaciones Técnicas</h3>
                <textarea name="especificaciones" rows="6" placeholder="Detalles técnicos, dimensiones, peso..."
                          class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all"><?php echo htmlspecialchars($producto['especificaciones'] ?? ''); ?></textarea>
            </div>
        </div>

        <div class="space-y-6">
            
            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-4">Precio e Impuestos</h3>
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Precio Unitario ($)</label>
                        <input type="number" step="0.01" name="precio" value="<?php echo $producto['precio'] ?? ''; ?>" required
                               class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg text-2xl font-black text-green-600 focus:ring-2 focus:ring-green-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Porcentaje de IVA (%)</label>
                        <input type="number" step="1" name="porcentaje_iva" value="<?php echo $producto['porcentaje_iva'] ?? 16; ?>" required
                               class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg font-bold">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-2">Existencia Inicial</label>
                        <input type="number" name="existencia" value="<?php echo $producto['existencia'] ?? ''; ?>" required
                               class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg font-bold">
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200">
                <h3 class="text-sm font-bold text-blue-600 uppercase tracking-widest mb-4">Imagen del Producto</h3>
                <?php if ($edit && !empty($producto['imagen']) && $producto['imagen'] != 'default.jpg'): ?>
                    <div class="mb-4 relative group">
                        <img src="../images/<?php echo $producto['imagen']; ?>" class="w-full h-40 object-contain rounded-lg border bg-gray-50">
                        <p class="text-[10px] text-gray-400 mt-1 text-center font-mono"><?php echo $producto['imagen']; ?></p>
                    </div>
                <?php endif; ?>
                <div class="mt-2">
                    <input type="file" name="imagen" accept="image/*" class="block w-full text-xs text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 cursor-pointer">
                    <p class="mt-2 text-[10px] text-gray-400">Formatos: JPG, PNG, WEBP. Máximo 2MB.</p>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-black py-4 rounded-xl shadow-lg transition-all transform hover:-translate-y-1 active:scale-95">
                <?php echo $edit ? 'ACTUALIZAR PRODUCTO' : 'GUARDAR PRODUCTO'; ?>
            </button>
            
            <a href="productos.php" class="block w-full text-center py-3 text-gray-500 font-bold hover:text-gray-800 transition-colors">
                Cancelar
            </a>
        </div>
    </form>
</div>

<?php include 'footer_admin.php'; ?>