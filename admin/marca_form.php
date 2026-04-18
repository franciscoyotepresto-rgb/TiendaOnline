<?php
require_once '../config.php';
requireAdmin();

$edit = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$marca = null;

if ($edit > 0) {
    $stmt = $conn->prepare("SELECT * FROM marcas WHERE id_marca = ?");
    $stmt->bind_param("i", $edit);
    $stmt->execute();
    $result = $stmt->get_result();
    $marca = $result->fetch_assoc();
    if (!$marca) {
        $_SESSION['mensaje'] = "La marca no existe.";
        $_SESSION['mensaje_tipo'] = 'error';
        header('Location: marcas.php');
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']); // Limpiamos espacios

    // 1. VALIDACIÓN DE CONTENIDO (Caja Blanca)
    // Buscamos que contenga al menos un carácter alfanumérico
    if (empty($nombre)) {
        $error = 'El nombre de la marca es obligatorio.';
    } elseif (!preg_match('/[a-zA-Z0-9]/', $nombre)) {
        // Bloquea si son solo símbolos como "!!!" o "###"
        $error = 'El nombre debe contener al menos una letra o un número.';
    } else {
        // 2. PREVENCIÓN DE ERROR 500 (Duplicados)
        // Consultamos antes de insertar para evitar que la BD truene el servidor
        $check_sql = "SELECT id_marca FROM marcas WHERE nombre = ? AND id_marca != ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("si", $nombre, $edit);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $error = "La marca '$nombre' ya existe. Intenta con otro nombre.";
        } else {
            // 3. GUARDADO SEGURO
            if ($edit > 0) {
                $stmt = $conn->prepare("UPDATE marcas SET nombre = ? WHERE id_marca = ?");
                $stmt->bind_param("si", $nombre, $edit);
            } else {
                $stmt = $conn->prepare("INSERT INTO marcas (nombre) VALUES (?)");
                $stmt->bind_param("s", $nombre);
            }

            if ($stmt->execute()) {
                $_SESSION['mensaje'] = $edit > 0 ? "Marca actualizada correctamente." : "Marca agregada correctamente.";
                $_SESSION['mensaje_tipo'] = 'exito';
                header('Location: marcas.php');
                exit;
            } else {
                $error = "Error al procesar la solicitud: " . $stmt->error;
            }
        }
        $check_stmt->close();
    }
}
?>

<?php include 'header_admin.php'; ?>

<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <a href="marcas.php" class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center mb-2 transition">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Volver al listado
        </a>
        <h2 class="text-3xl font-bold text-gray-800">
            <?php echo $edit > 0 ? 'Editar Marca' : 'Nueva Marca'; ?>
        </h2>
    </div>

    <?php if ($error): ?>
        <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-lg flex items-center shadow-sm">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <span class="font-medium"><?php echo htmlspecialchars($error); ?></span>
        </div>
    <?php endif; ?>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-8">
        <form method="post" action="marca_form.php<?php echo $edit > 0 ? "?edit=$edit" : ''; ?>" class="space-y-6">
            <div>
                <label for="nombre" class="block text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">
                    Nombre de la marca *
                </label>
                <input type="text" name="nombre" id="nombre" required maxlength="50" 
                       value="<?php echo htmlspecialchars($marca['nombre'] ?? ''); ?>"
                       placeholder="Ej. Deacero, Ternium..."
                       class="w-full px-4 py-3 bg-slate-50 border border-gray-300 text-gray-900 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all font-medium">
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" 
                        class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg transition shadow-md">
                    <?php echo $edit > 0 ? 'Actualizar Marca' : 'Guardar Nueva Marca'; ?>
                </button>
                <a href="marcas.php" 
                   class="px-6 py-3 bg-white border border-gray-300 text-gray-700 font-bold rounded-lg hover:bg-gray-50 transition shadow-sm">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>

<?php include 'footer_admin.php'; ?>