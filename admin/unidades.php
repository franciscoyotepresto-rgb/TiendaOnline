<?php
require_once '../config.php';
requireAdmin();

// Procesar eliminación (Lógica original mantenida)
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $check = $conn->prepare("SELECT COUNT(*) FROM productos WHERE id_unidad = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        $_SESSION['mensaje'] = "No se puede eliminar la unidad porque hay productos que la utilizan.";
        $_SESSION['mensaje_tipo'] = 'error';
    } else {
        $delete = $conn->prepare("DELETE FROM unidades WHERE id_unidad = ?");
        $delete->bind_param("i", $id);
        if ($delete->execute()) {
            $_SESSION['mensaje'] = "Unidad eliminada correctamente.";
            $_SESSION['mensaje_tipo'] = 'exito';
        } else {
            $_SESSION['mensaje'] = "Error al eliminar: " . $delete->error;
            $_SESSION['mensaje_tipo'] = 'error';
        }
        $delete->close();
    }
    header('Location: unidades.php');
    exit;
}

$unidades = $conn->query("SELECT * FROM unidades ORDER BY nombre");

$mensaje = '';
$mensaje_tipo = '';
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $mensaje_tipo = $_SESSION['mensaje_tipo'] ?? 'exito';
    unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']);
}
?>

<?php include 'header_admin.php'; ?>

<div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
    <div>
        <h2 class="text-3xl font-bold text-gray-800">Unidades de Medida</h2>
        <p class="text-gray-500 text-sm">Gestiona las magnitudes para el inventario (Kg, Pieza, Metro, etc.)</p>
    </div>
    <a href="unidad_form.php" class="inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white font-bold py-2.5 px-5 rounded-lg transition shadow-md group">
        <svg class="w-5 h-5 mr-2 transform group-hover:rotate-90 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Agregar nueva unidad
    </a>
</div>

<?php if ($mensaje): ?>
    <div class="mb-6 p-4 rounded-lg border flex items-center shadow-sm <?php echo ($mensaje_tipo == 'exito') ? 'bg-green-50 border-green-200 text-green-800' : 'bg-red-50 border-red-200 text-red-800'; ?>">
        <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
            <?php if ($mensaje_tipo == 'exito'): ?>
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            <?php else: ?>
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            <?php endif; ?>
        </svg>
        <span class="font-medium"><?php echo htmlspecialchars($mensaje); ?></span>
    </div>
<?php endif; ?>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 border-b border-gray-200">
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider w-24">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Nombre</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-center">Abreviatura</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if ($unidades->num_rows == 0): ?>
                    <tr><td colspan="4" class="px-6 py-10 text-center text-gray-400 italic">No hay unidades registradas.</td></tr>
                <?php else: ?>
                    <?php while ($row = $unidades->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-sm font-mono text-gray-400">#<?php echo $row['id_unidad']; ?></td>
                        <td class="px-6 py-4 text-sm font-semibold text-gray-800"><?php echo htmlspecialchars($row['nombre']); ?></td>
                        <td class="px-6 py-4 text-center">
                            <span class="bg-slate-100 text-slate-600 px-2 py-1 rounded text-xs font-bold border border-slate-200 uppercase">
                                <?php echo htmlspecialchars($row['n_corto']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="unidad_form.php?edit=<?php echo $row['id_unidad']; ?>" class="inline-flex items-center px-3 py-1.5 bg-white border border-gray-300 text-gray-700 text-xs font-bold rounded-md hover:bg-gray-50 hover:text-blue-600 transition shadow-sm">✏️ Editar</a>
                            <a href="unidades.php?delete=<?php echo $row['id_unidad']; ?>" onclick="return confirm('¿Estás seguro?')" class="inline-flex items-center px-3 py-1.5 bg-white border border-red-200 text-red-600 text-xs font-bold rounded-md hover:bg-red-50 transition shadow-sm">🗑️ Eliminar</a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer_admin.php'; ?>