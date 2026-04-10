<?php
require_once '../config.php';
requireCliente();

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Obtener datos actuales del usuario
$stmt = $conn->prepare("SELECT Nombre, ApellidoPaterno, ApellidoMaterno, Edad, Sexo, Email, Telefono FROM usuarios WHERE idUsuario = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellido_p = trim($_POST['apellido_p']);
    $apellido_m = trim($_POST['apellido_m']);
    $edad = intval($_POST['edad']);
    $sexo = $_POST['sexo'];
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Validaciones básicas
    if (empty($nombre) || empty($apellido_p) || empty($email)) {
        $error = 'Nombre, apellido paterno y email son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Email no válido.';
    } elseif ($edad < 18 || $edad > 99) {
        $error = 'La edad debe estar entre 18 y 99 años.';
    } elseif (!in_array($sexo, ['M', 'F'])) {
        $error = 'Selecciona un sexo válido.';
    } elseif (!empty($password) && $password != $confirm) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (!empty($password) && strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        // Verificar si el email ya existe (y no es el suyo)
        $check = $conn->prepare("SELECT idUsuario FROM usuarios WHERE Email = ? AND idUsuario != ?");
        $check->bind_param("si", $email, $user_id);
        $check->execute();
        $check->store_result();
        if ($check->num_rows > 0) {
            $error = 'El correo electrónico ya está siendo usado por otro usuario.';
        } else {
            if (!empty($password)) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE usuarios SET Nombre=?, ApellidoPaterno=?, ApellidoMaterno=?, Edad=?, Sexo=?, Email=?, Telefono=?, password=? WHERE idUsuario=?");
                $stmt->bind_param("sssissssi", $nombre, $apellido_p, $apellido_m, $edad, $sexo, $email, $telefono, $hash, $user_id);
            } else {
                $stmt = $conn->prepare("UPDATE usuarios SET Nombre=?, ApellidoPaterno=?, ApellidoMaterno=?, Edad=?, Sexo=?, Email=?, Telefono=? WHERE idUsuario=?");
                $stmt->bind_param("sssisssi", $nombre, $apellido_p, $apellido_m, $edad, $sexo, $email, $telefono, $user_id);
            }
            if ($stmt->execute()) {
                // Actualizar nombre en sesión
                $_SESSION['user_nombre'] = $nombre . ' ' . $apellido_p;
                $success = 'Perfil actualizado correctamente.';
                // Refrescar datos
                $user['Nombre'] = $nombre;
                $user['ApellidoPaterno'] = $apellido_p;
                $user['ApellidoMaterno'] = $apellido_m;
                $user['Edad'] = $edad;
                $user['Sexo'] = $sexo;
                $user['Email'] = $email;
                $user['Telefono'] = $telefono;
            } else {
                $error = 'Error al actualizar: ' . $stmt->error;
            }
        }
        $check->close();
    }
}
?>
<?php include 'header_cliente.php'; ?>

<h2>Mi Perfil</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>
<?php if ($success): ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php endif; ?>

<script src="../js/cliente.js"></script>
<form method="post" action="perfil.php" onsubmit="return validarPerfil()">
    <p>
        <label>Nombre *:</label><br>
        <input type="text" name="nombre" id="nombre" required value="<?php echo htmlspecialchars($user['Nombre']); ?>">
    </p>
    <p>
        <label>Apellido Paterno *:</label><br>
        <input type="text" name="apellido_p" id="apellido_p" required value="<?php echo htmlspecialchars($user['ApellidoPaterno']); ?>">
    </p>
    <p>
        <label>Apellido Materno:</label><br>
        <input type="text" name="apellido_m" id="apellido_m" value="<?php echo htmlspecialchars($user['ApellidoMaterno']); ?>">
    </p>
    <p>
        <label>Edad:</label><br>
        <input type="number" name="edad" id="edad" min="18" max="99" required value="<?php echo $user['Edad']; ?>">
    </p>
    <p>
        <label>Sexo:</label><br>
        <select name="sexo" id="sexo" required>
            <option value="">Seleccionar</option>
            <option value="M" <?php echo ($user['Sexo']=='M') ? 'selected' : ''; ?>>Masculino</option>
            <option value="F" <?php echo ($user['Sexo']=='F') ? 'selected' : ''; ?>>Femenino</option>
        </select>
    </p>
    <p>
        <label>Correo electrónico *:</label><br>
        <input type="email" name="email" id="email" required value="<?php echo htmlspecialchars($user['Email']); ?>">
    </p>
    <p>
        <label>Teléfono:</label><br>
        <input type="text" name="telefono" id="telefono" value="<?php echo htmlspecialchars($user['Telefono']); ?>">
    </p>
    <p>
        <label>Nueva contraseña (dejar en blanco si no deseas cambiarla):</label><br>
        <input type="password" name="password" id="password">
    </p>
    <p>
        <label>Confirmar nueva contraseña:</label><br>
        <input type="password" name="confirm_password" id="confirm_password">
    </p>
    <p>
        <button type="submit">Actualizar perfil</button>
        <a href="index.php">Cancelar</a>
        <a href="direcciones.php">📦 Gestionar direcciones de envío</a>
    </p>
</form>

<?php include 'footer_cliente.php'; ?>