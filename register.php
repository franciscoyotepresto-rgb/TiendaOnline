<?php
require_once 'config.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm = $_POST['confirm_password'];

    // Validaciones básicas
    if (empty($email) || empty($password) || empty($confirm)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo electrónico no válido.';
    } elseif ($password !== $confirm) {
        $error = 'Las contraseñas no coinciden.';
    } elseif (strlen($password) < 6) {
        $error = 'La contraseña debe tener al menos 6 caracteres.';
    } else {
        // Verificar si el email ya existe
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $error = 'El correo ya está registrado.';
        } else {
            // Crear usuario (rol cliente por defecto)
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (email, password, role) VALUES (?, ?, 'cliente')");
            $stmt->bind_param("ss", $email, $hash);
            if ($stmt->execute()) {
                $success = 'Registro exitoso. Ahora puedes <a href="login.php">iniciar sesión</a>.';
            } else {
                $error = 'Error al registrar: ' . $conn->error;
            }
        }
        $stmt->close();
    }
}
?>
<?php include 'header.php'; ?>

<h2>Registro de cliente</h2>
<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>
<?php if ($success): ?>
    <p style="color:green;"><?php echo $success; ?></p>
<?php else: ?>
    <form method="post" action="register.php">
        <p>
            <label>Correo electrónico:</label><br>
            <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </p>
        <p>
            <label>Contraseña (mínimo 6 caracteres):</label><br>
            <input type="password" name="password" required>
        </p>
        <p>
            <label>Confirmar contraseña:</label><br>
            <input type="password" name="confirm_password" required>
        </p>
        <p>
            <button type="submit">Registrarse</button>
            <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
        </p>
    </form>
<?php endif; ?>

<?php include 'footer.php'; ?>