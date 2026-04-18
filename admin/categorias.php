<?php
require_once '../config.php';
requireAdmin();

// Procesar eliminación
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $check = $conn->prepare("SELECT COUNT(*) FROM productos WHERE id_categoria = ?");
    $check->bind_param("i", $id);
    $check->execute();
    $check->bind_result($count);
    $check->fetch();
    $check->close();

    if ($count > 0) {
        $_SESSION['mensaje'] = "No se puede eliminar la categoría porque tiene productos asociados.";
        $_SESSION['mensaje_tipo'] = 'error';
    } else {
        $stmt = $conn->prepare("DELETE FROM categorias WHERE id_categoria = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "Categoría eliminada con éxito.";
            $_SESSION['mensaje_tipo'] = 'exito';
        }
        $stmt->close();
    }
    header('Location: categorias.php');
    exit;
}

$result = $conn->query("SELECT * FROM categorias ORDER BY descripcion ASC");
include 'header_admin.php';
?>

<div class="max-w-4xl mx-auto">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-black text-slate-800 uppercase tracking-tighter">Categorías</h1>
            <p class="text-slate-500 text-sm">Gestión del catálogo de productos</p>
        </div>
        <a href="categoria_form.php" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-xl shadow-lg transition text-center">
            + Nueva Categoría
        </a>
    </div>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="mb-6 p-4 rounded-lg <?php echo $_SESSION['mensaje_tipo'] == 'exito' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'; ?> font-bold text-sm">
            <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje'], $_SESSION['mensaje_tipo']); ?>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 border-b border-slate-200">
                <tr>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">ID</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Descripción</th>
                    <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="hover:bg-slate-50 transition">
                        <td class="px-6 py-4 text-sm font-mono text-slate-400">#<?php echo $row['id_categoria']; ?></td>
                        <td class="px-6 py-4 text-sm font-semibold text-slate-800"><?php echo htmlspecialchars($row['descripcion']); ?></td>
                        <td class="px-6 py-4 text-right space-x-2">
                            <a href="categoria_form.php?edit=<?php echo $row['id_categoria']; ?>" 
                               class="inline-flex items-center px-3 py-1.5 bg-white border border-slate-300 text-slate-700 text-xs font-bold rounded-md hover:bg-slate-50 transition shadow-sm">
                                ✏️ Editar
                            </a>
                            <a href="categorias.php?delete=<?php echo $row['id_categoria']; ?>" 
                               onclick="return confirm('¿Seguro que deseas eliminar esta categoría?');"
                               class="inline-flex items-center px-3 py-1.5 bg-white border border-red-200 text-red-600 text-xs font-bold rounded-md hover:bg-red-50 transition shadow-sm">
                                🗑️ Eliminar
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'footer_admin.php'; ?>