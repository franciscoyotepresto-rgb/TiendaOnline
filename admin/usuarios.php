<?php
require_once '../config.php';
requireAdmin();

$error = '';
$success = '';
$editando = false;
$usuario = null;

// Procesar eliminación
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id != $_SESSION['user_id']) {
        $stmt = $conn->prepare("DELETE FROM usuarios WHERE idUsuario = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $success = "Usuario eliminado correctamente.";
        } else {
            $error = "Error al eliminar: " . $conn->error;
        }
        $stmt->close();
    } else {
        $error = "No puedes eliminarte a ti mismo.";
    }
}

// Obtener datos para edición
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE idUsuario = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $usuario = $result->fetch_assoc();
        $editando = true;
    }
    $stmt->close();
}

// Procesar formulario (agregar o editar)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['Nombre']);
    $ap = trim($_POST['ApellidoPaterno']);
    $am = trim($_POST['ApellidoMaterno']);
    $email = trim($_POST['Email']);
    $id_rol = intval($_POST['id_rol']);
    $password = $_POST['Password'];

    if ($editando) {
        $idUsuario = intval($_POST['idUsuario']);
        if (!empty($password)) {
            $pass_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE usuarios SET Nombre=?, ApellidoPaterno=?, ApellidoMaterno=?, Email=?, Password=?, id_rol=? WHERE idUsuario=?");
            $stmt->bind_param("sssssii", $nombre, $ap, $am, $email, $pass_hash, $id_rol, $idUsuario);
        } else {
            $stmt = $conn->prepare("UPDATE usuarios SET Nombre=?, ApellidoPaterno=?, ApellidoMaterno=?, Email=?, id_rol=? WHERE idUsuario=?");
            $stmt->bind_param("ssssii", $nombre, $ap, $am, $email, $id_rol, $idUsuario);
        }
        
        if ($stmt->execute()) {
            header("Location: usuarios.php?success=1");
            exit;
        } else {
            $error = "Error al actualizar: " . $conn->error;
        }
    } else {
        // Lógica para agregar nuevo usuario...
        $pass_hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (Nombre, ApellidoPaterno, ApellidoMaterno, Email, Password, id_rol) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("sssssi", $nombre, $ap, $am, $email, $pass_hash, $id_rol);
        if ($stmt->execute()) {
            $success = "Usuario creado con éxito.";
        } else {
            $error = "Error al crear: " . $conn->error;
        }
    }
}

if (isset($_GET['success'])) $success = "Usuario actualizado con éxito.";

$usuarios = $conn->query("SELECT u.*, r.descripcion as rol_desc FROM usuarios u JOIN roles r ON u.id_rol = r.id_rol ORDER BY u.idUsuario DESC");
$roles = $conn->query("SELECT * FROM roles");

include 'header_admin.php'; 
?>

<div class="mb-8">
    <h2 class="text-3xl font-bold text-gray-800">Gestión de Usuarios</h2>
    <p class="text-gray-500 text-sm">Administra los accesos y roles del personal y clientes.</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    
    <div class="lg:col-span-1">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-gray-200 sticky top-4">
            <h3 class="text-lg font-bold text-gray-700 mb-6 flex items-center">
                <?php echo $editando ? '✏️ Editar Usuario' : '➕ Nuevo Usuario'; ?>
            </h3>

            <?php if ($error): ?>
                <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 text-sm rounded-lg"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="mb-4 p-3 bg-green-50 border border-green-200 text-green-700 text-sm rounded-lg"><?php echo $success; ?></div>
            <?php endif; ?>

            <form method="post" class="space-y-4">
                <?php if ($editando): ?>
                    <input type="hidden" name="idUsuario" value="<?php echo $usuario['idUsuario']; ?>">
                <?php endif; ?>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Nombre</label>
                    <input type="text" name="Nombre" value="<?php echo $usuario['Nombre'] ?? ''; ?>" required
                           class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Apellido Pat.</label>
                        <input type="text" name="ApellidoPaterno" value="<?php echo $usuario['ApellidoPaterno'] ?? ''; ?>" required
                               class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Apellido Mat.</label>
                        <input type="text" name="ApellidoMaterno" value="<?php echo $usuario['ApellidoMaterno'] ?? ''; ?>"
                               class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Correo Electrónico</label>
                    <input type="email" name="Email" value="<?php echo $usuario['Email'] ?? ''; ?>" required
                           class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Contraseña <?php echo $editando ? '(Opcional)' : ''; ?></label>
                    <input type="password" name="Password" <?php echo $editando ? '' : 'required'; ?>
                           class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 outline-none">
                    <?php if ($editando): ?>
                        <p class="text-[10px] text-gray-400 mt-1 italic">Dejar en blanco para no cambiar.</p>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-400 uppercase mb-1">Rol de Usuario</label>
                    <select name="id_rol" class="w-full px-4 py-2 bg-slate-50 border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-500">
                        <?php while ($rol = $roles->fetch_assoc()): ?>
                            <option value="<?php echo $rol['id_rol']; ?>" <?php echo ($editando && $usuario['id_rol'] == $rol['id_rol']) ? 'selected' : ''; ?>>
                                <?php echo $rol['descripcion']; ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="pt-4 space-y-2">
                    <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition shadow-md uppercase text-sm tracking-wider">
                        <?php echo $editando ? 'Actualizar Datos' : 'Registrar Usuario'; ?>
                    </button>
                    <?php if ($editando): ?>
                        <a href="usuarios.php" class="block text-center py-2 text-gray-500 text-sm hover:underline">Cancelar edición</a>
                    <?php endif; ?>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Usuario</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider">Rol</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase tracking-wider text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php while ($row = $usuarios->fetch_assoc()): ?>
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-gray-800"><?php echo $row['Nombre'] . ' ' . $row['ApellidoPaterno']; ?></div>
                                <div class="text-xs text-gray-500 font-mono"><?php echo $row['Email']; ?></div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2 py-1 rounded-full text-[10px] font-bold uppercase border <?php echo $row['id_rol'] == 1 ? 'bg-purple-50 border-purple-200 text-purple-700' : 'bg-gray-50 border-gray-200 text-gray-600'; ?>">
                                    <?php echo $row['rol_desc']; ?>
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    <a href="usuarios.php?edit=<?php echo $row['idUsuario']; ?>" class="p-2 bg-slate-100 rounded-md hover:bg-blue-100 hover:text-blue-600 transition" title="Editar">✏️</a>
                                    <?php if ($row['idUsuario'] != $_SESSION['user_id']): ?>
                                        <a href="usuarios.php?delete=<?php echo $row['idUsuario']; ?>" onclick="return confirm('¿Eliminar este usuario?')" class="p-2 bg-slate-100 rounded-md hover:bg-red-100 hover:text-red-600 transition" title="Eliminar">🗑️</a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php include 'footer_admin.php'; ?>
