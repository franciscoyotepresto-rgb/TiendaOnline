<?php
require_once '../config.php';
requireAdmin();

$edit = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$unidad = null;

if ($edit > 0) {
    $stmt = $conn->prepare("SELECT * FROM unidades WHERE id_unidad = ?");
    $stmt->bind_param("i", $edit);
    $stmt->execute();
    $result = $stmt->get_result();
    $unidad = $result->fetch_assoc();
    if (!$unidad) {
        $_SESSION['mensaje'] = "La unidad no existe.";
        $_SESSION['mensaje_tipo'] = 'error';
        header('Location: unidades.php');
        exit;
    }
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $n_corto = trim($_POST['n_corto']);

    if (empty($nombre) || empty($n_corto)) {
        $error = 'Todos los campos son obligatorios.';
    } 
    elseif (!preg_match('/[a-zA-Z0-9]/', $nombre) || !preg_match('/[a-zA-Z0-9]/', $n_corto)) {
        $error = 'Tanto el nombre como la abreviatura deben contener al menos una letra o un número.';
    } 
    else {
        $check_sql = "SELECT nombre, n_corto FROM unidades WHERE (nombre = ? OR n_corto = ?) AND id_unidad != ? LIMIT 1";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ssi", $nombre, $n_corto, $edit);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $existente = $check_result->fetch_assoc();
            $existente_nombre = htmlspecialchars($existente['nombre']);
            $existente_corto = htmlspecialchars($existente['n_corto']);
            
            $error = "Ya existe una unidad con estos datos: [Nombre: $existente_nombre] y [Abreviatura: $existente_corto].";
        } else {
            if ($edit > 0) {
                $stmt = $conn->prepare("UPDATE unidades SET nombre = ?, n_corto = ? WHERE id_unidad = ?");
                $stmt->bind_param("ssi", $nombre, $n_corto, $edit);
            } else {
                $stmt = $conn->prepare("INSERT INTO unidades (nombre, n_corto) VALUES (?, ?)");
                $stmt->bind_param("ss", $nombre, $n_corto);
            }
            if ($stmt->execute()) {
                $_SESSION['mensaje'] = $edit > 0 ? "Unidad actualizada correctamente." : "Unidad agregada correctamente.";
                $_SESSION['mensaje_tipo'] = 'exito';
                header('Location: unidades.php');
                exit;
            } else {
                $error = "Error crítico al guardar: " . $stmt->error;
            }
        }
        $check_stmt->close();
    }
}
?>

<?php include 'header_admin.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="unidades.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center mb-2 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            Volver al listado
        </a>
        <h2 class="text-3xl font-bold text-gray-800"><?php echo $edit > 0 ? 'Editar Unidad' : 'Nueva Unidad'; ?></h2>
    </div>

    <?php if ($error): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path></svg>
            <span class="font-medium"><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form method="post" action="unidad_form.php<?php echo $edit > 0 ? "?edit=$edit" : ''; ?>" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="md:col-span-2">
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Nombre de la unidad *</label>
                    <input type="text" name="nombre" required maxlength="10" value="<?php echo htmlspecialchars($unidad['nombre'] ?? ''); ?>" placeholder="Ej. Kilogramo"
                           class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-medium">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-2">Abreviatura *</label>
                    <input type="text" name="n_corto" required maxlength="5" value="<?php echo htmlspecialchars($unidad['n_corto'] ?? ''); ?>" placeholder="Kg"
                           class="w-full px-4 py-3 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-medium text-center uppercase">
                </div>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md">
                    Guardar Cambios
                </button>
                <a href="unidades.php" class="px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50 transition shadow-sm">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer_admin.php'; ?>