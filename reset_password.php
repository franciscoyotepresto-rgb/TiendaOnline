<?php
require_once 'config.php';
if (isLogged()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';
$code = isset($_GET['code']) ? trim($_GET['code']) : '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $code = trim($_POST['code']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    if (empty($code) || empty($password) || empty($confirm)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif ($password !== $confirm) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        // Verificar código
        $stmt = $conn->prepare("
            SELECT r.id, r.user_id 
            FROM recuperacion r 
            WHERE r.code = ? AND r.used = 0 AND r.expires_at > NOW()
        ");
        $stmt->bind_param("s", $code);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($row = $result->fetch_assoc()) {
            // Marcar código como usado
            $update = $conn->prepare("UPDATE recuperacion SET used = 1 WHERE id = ?");
            $update->bind_param("i", $row['id']);
            $update->execute();
            $update->close();

            // Actualizar contraseña
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $update_pass = $conn->prepare("UPDATE usuarios SET password = ? WHERE idUsuario = ?");
            $update_pass->bind_param("si", $hash, $row['user_id']);
            if ($update_pass->execute()) {
                $success = "Contraseña actualizada correctamente. Ahora puedes iniciar sesión con tu nueva contraseña.";
            } else {
                $error = "Error al actualizar la contraseña. Intenta nuevamente.";
            }
            $update_pass->close();
        } else {
            $error = "Código inválido o expirado. Solicita uno nuevo.";
        }
        $stmt->close();
    }
}
include 'header.php';
?>
<h2>Restablecer contraseña</h2>
<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
    <p><a href="login.php">Iniciar sesión</a></p>
<?php else: ?>
    <form method="post">
        <p>
            <label>Código de verificación:</label><br>
            <input type="text" name="code" required value="<?php echo htmlspecialchars($code); ?>">
        </p>
        <p>
            <label>Nueva contraseña:</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <label>Confirmar contraseña:</label><br>
            <input type="password" name="confirm_password" required>
        </p>
        <button type="submit">Restablecer contraseña</button>
        <a href="forgot_password.php">Solicitar nuevo código</a>
    </form>
<?php endif; ?>
<?php include 'footer.php'; ?>