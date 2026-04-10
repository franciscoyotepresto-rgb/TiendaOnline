<?php
require_once 'config.php';

if (isLogged()) {
    header('Location: index.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $error = 'Todos los campos son obligatorios.';
    } else {
        $stmt = $conn->prepare("SELECT idUsuario, Nombre, ApellidoPaterno, password, id_rol FROM usuarios WHERE Email = ?");
        if (!$stmt) {
            die("Error en la consulta: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 1) {
            $stmt->bind_result($id, $nombre, $apellido, $hash, $rol);
            $stmt->fetch();
            if (password_verify($password, $hash)) {
                $_SESSION['user_id'] = $id;
                $_SESSION['user_nombre'] = $nombre . ' ' . $apellido;
                $_SESSION['user_rol'] = $rol;
                $_SESSION['user_email'] = $email;
                carritoMigrarSesionAUsuario($id);
                header('Location: index.php');
                if($rol == 1){
                   header('Location: admin/index.php');  
                }
                exit;
            } else {
                $error = 'Contraseña incorrecta.';
            }
        } else {
            $error = 'El correo no está registrado.';
        }
        $stmt->close();
    }
}
?>
<?php include 'header.php'; ?>

<h2>Iniciar sesión</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>

<form method="post" action="login.php">
    <p>
        <label>Correo electrónico:</label><br>
        <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
    </p>
    <p>
        <label>Contraseña:</label><br>
        <input type="password" name="password" required>
    </p>
    <p>
        <button type="submit">Entrar</button>
        <a href="registro.php">¿No tienes cuenta? Regístrate</a>
    </p>
    <p>
        <a href="forgot_password.php">¿Olvidaste tu contraseña?</a>
    </p>
</form>

<?php include 'footer.php'; ?>