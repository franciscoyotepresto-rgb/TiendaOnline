<?php
require_once '../config.php';
requireAdmin();

// Procesar acciones (Lógica original intacta)
if (isset($_POST['accion'])) {
    $accion = $_POST['accion'];
    $id = isset($_POST['id_categoria']) ? intval($_POST['id_categoria']) : 0;
    $descripcion = trim($_POST['descripcion']);

    if ($accion == 'agregar' && !empty($descripcion)) {
        $stmt = $conn->prepare("INSERT INTO categorias (descripcion) VALUES (?)");
        $stmt->bind_param("s", $descripcion);
        $stmt->execute();
    } elseif ($accion == 'editar' && $id > 0 && !empty($descripcion)) {
        $stmt = $conn->prepare("UPDATE categorias SET descripcion = ? WHERE id_categoria = ?");
        $stmt->bind_param("si", $descripcion, $id);
        $stmt->execute();
    } elseif ($accion == 'eliminar' && $id > 0) {
        $check = $conn->prepare("SELECT COUNT(*) FROM productos WHERE id_categoria = ?");
        $check->bind_param("i", $id);
        $check->execute();
        $check->bind_result($count);
        $check->fetch();
        $check->close();
        if ($count == 0) {
            $stmt = $conn->prepare("DELETE FROM categorias WHERE id_categoria = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
        }
    }
}

$categorias = $conn->query("SELECT * FROM categorias ORDER BY descripcion");
?>

<?php include 'header_admin.php'; ?>

<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Categorías</h2>
    <p class="text-gray-500 text-sm">Organiza tus productos por grupos para facilitar la navegación.</p>
</div>

<div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 mb-8">
    <form method="post" class="flex flex-col md:flex-row gap-4">
        <input type="hidden" name="accion" value="agregar">
        <input type="text" name="descripcion" placeholder="Nueva categoría (ej. Aceros, Herramientas)" required
               class="flex-1 px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition shadow-md">
            + Agregar Categoría
        </button>
    </form>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-24">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Descripción</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php while ($row = $categorias->fetch_assoc()): ?>
                <tr class="hover:bg-slate-50 transition-colors">
                    <td class="px-6 py-4 text-sm font-mono text-gray-400">#<?php echo $row['id_categoria']; ?></td>
                    <td class="px-6 py-4">
                        <form method="post" class="flex gap-2">
                            <input type="hidden" name="accion" value="editar">
                            <input type="hidden" name="id_categoria" value="<?php echo $row['id_categoria']; ?>">
                            <input type="text" name="descripcion" value="<?php echo htmlspecialchars($row['descripcion']); ?>" required
                                   class="px-3 py-1 bg-transparent border-b border-transparent focus:border-blue-500 focus:bg-white rounded outline-none transition-all w-full md:w-64 font-medium text-gray-800">
                            <button type="submit" class="text-xs text-blue-600 font-bold hover:underline">Actualizar</button>
                        </form>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <form method="post" onsubmit="return confirm('¿Eliminar categoría?');" class="inline">
                            <input type="hidden" name="accion" value="eliminar">
                            <input type="hidden" name="id_categoria" value="<?php echo $row['id_categoria']; ?>">
                            <button type="submit" class="text-red-500 hover:text-red-700 text-sm p-2 transition">
                                🗑️ Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer_admin.php'; ?>