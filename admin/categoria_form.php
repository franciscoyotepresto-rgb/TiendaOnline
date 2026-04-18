<?php
require_once '../config.php';
requireAdmin();

$edit = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$categoria = null;
$error = '';
$exito_mensaje = '';

// Cargar datos si es edición
if ($edit > 0 && $_SERVER['REQUEST_METHOD'] != 'POST') {
    $stmt = $conn->prepare("SELECT * FROM categorias WHERE id_categoria = ?");
    $stmt->bind_param("i", $edit);
    $stmt->execute();
    $categoria = $stmt->get_result()->fetch_assoc();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $descripcion = trim($_POST['descripcion']);

    // 1. Validaciones de contenido
    if (empty($descripcion)) {
        $error = 'La descripción de la categoría es obligatoria.';
    } elseif (!preg_match('/[a-zA-Z0-9]/', $descripcion)) {
        $error = 'La categoría debe contener al menos una letra o un número.';
    } else {
        // 2. Validación de duplicados
        $check_sql = "SELECT descripcion FROM categorias WHERE descripcion = ? AND id_categoria != ? LIMIT 1";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $descripcion, $edit);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $existente = $check_result->fetch_assoc();
            $error = "Ya existe una categoría con este nombre: [" . htmlspecialchars($existente['descripcion']) . "].";
        } else {
            // 3. Guardado
            if ($edit > 0) {
                $stmt = $conn->prepare("UPDATE categorias SET descripcion = ? WHERE id_categoria = ?");
                $stmt->bind_param("si", $descripcion, $edit);
            } else {
                $stmt = $conn->prepare("INSERT INTO categorias (descripcion) VALUES (?)");
                $stmt->bind_param("s", $descripcion);
            }

            if ($stmt->execute()) {
                $exito_mensaje = "Categoría guardada correctamente: [" . htmlspecialchars($descripcion) . "]";
            } else {
                $error = "Error al guardar: " . $stmt->error;
            }
        }
        $check_stmt->close();
    }
}

include 'header_admin.php';
?>

<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-8">
        <h1 class="text-2xl font-black text-slate-800 uppercase tracking-tighter">
            <?php echo $edit > 0 ? 'Editar Categoría' : 'Nueva Categoría'; ?>
        </h1>
        <a href="categorias.php" class="text-slate-500 hover:text-slate-800 text-sm font-bold transition">← Volver</a>
    </div>

    <div class="bg-white rounded-2xl shadow-xl border border-slate-200 p-8">
        <?php if ($error): ?>
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 shadow-sm">
                <p class="text-red-700 font-bold text-sm">⚠️ Error</p>
                <p class="text-red-600 text-xs"><?php echo $error; ?></p>
            </div>
        <?php endif; ?>

        <?php if ($exito_mensaje): ?>
            <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 shadow-sm">
                <p class="text-green-700 font-bold text-sm">✅ ¡Listo!</p>
                <p class="text-green-600 text-xs"><?php echo $exito_mensaje; ?></p>
                <a href="categorias.php" class="inline-block mt-2 text-green-800 underline text-[10px] font-bold uppercase">Ver listado completo</a>
            </div>
        <?php endif; ?>

        <form method="post" class="space-y-6">
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase mb-2">Nombre de la Categoría</label>
                <input type="text" name="descripcion" maxlength="50" required
                       value="<?php echo htmlspecialchars($descripcion ?? $categoria['descripcion'] ?? ''); ?>"
                       class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all font-medium"
                       placeholder="Ej. Tuberías, Herramientas...">
            </div>

            <div class="pt-4 border-t border-slate-100 flex gap-4">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg shadow-lg transition">
                    <?php echo $edit > 0 ? 'Actualizar Categoría' : 'Guardar Categoría'; ?>
                </button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer_admin.php'; ?>