<?php
require_once 'config.php';

if (isLogged()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recoger datos del formulario
    $nombre = trim($_POST['nombre']);
    $apellido_p = trim($_POST['apellido_p']);
    $apellido_m = trim($_POST['apellido_m']);
    $edad = isset($_POST['edad']) ? intval($_POST['edad']) : 0;
    $sexo = $_POST['sexo'] ?? '';
    $email = trim($_POST['email']);
    $telefono = trim($_POST['telefono']);
    $password = $_POST['password'];

    // Validaciones del lado del servidor
    $errores = [];

    // Nombre
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio.";
    } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombre)) {
        $errores[] = "El nombre solo puede contener letras y espacios.";
    }

    // Apellido paterno
    if (empty($apellido_p)) {
        $errores[] = "El apellido paterno es obligatorio.";
    } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $apellido_p)) {
        $errores[] = "El apellido paterno solo puede contener letras y espacios.";
    }

    // Apellido materno (opcional)
    if (!empty($apellido_m) && !preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $apellido_m)) {
        $errores[] = "El apellido materno solo puede contener letras y espacios.";
    }

    // Edad
    if (empty($edad) || !is_numeric($edad) || $edad < 18 || $edad > 99) {
        $errores[] = "La edad debe ser un número entero entre 18 y 99.";
    }

    // Sexo
    if ($sexo !== 'M' && $sexo !== 'F') {
        $errores[] = "Debe seleccionar un sexo válido (Masculino o Femenino).";
    }

    // Email
    if (empty($email)) {
        $errores[] = "El correo electrónico es obligatorio.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "Correo electrónico no válido.";
    }

    // Teléfono (opcional pero con formato)
    if (!empty($telefono) && !preg_match('/^[0-9\-]+$/', $telefono)) {
        $errores[] = "El teléfono solo puede contener números y guiones.";
    }

    // Contraseña
    if (empty($password)) {
        $errores[] = "La contraseña es obligatoria.";
    } elseif (strlen($password) < 6) {
        $errores[] = "La contraseña debe tener al menos 6 caracteres.";
    }

    // Si no hay errores, proceder
    if (empty($errores)) {
        // Verificar si el email ya existe
        $check = $conn->prepare("SELECT idUsuario FROM usuarios WHERE Email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $error = 'El correo electrónico ya está registrado.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO usuarios (Nombre, ApellidoPaterno, ApellidoMaterno, Edad, Sexo, Email, Telefono, password, id_rol) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 2)");
            $stmt->bind_param("sssissss", $nombre, $apellido_p, $apellido_m, $edad, $sexo, $email, $telefono, $hash);
            if ($stmt->execute()) {
                $success = 'Registro exitoso. Ahora puedes iniciar sesión.';
            } else {
                $error = 'Error al registrar: ' . $stmt->error;
            }
            $stmt->close();
        }
        $check->close();
    } else {
        $error = implode('<br>', $errores);
    }
}
?>
<?php include 'header.php'; ?>

<h2>Registro de usuario</h2>

<?php if ($error): ?>
    <p style="color:red;"><?php echo $error; ?></p>
<?php endif; ?>
<?php if ($success): ?>
    <p style="color:green;"><?php echo $success; ?></p>
    <a href="login.php">Iniciar sesión</a>
<?php else: ?>
    <!-- Incluir el script de validación -->
    <script src="js/registro.js"></script>
    
    <form method="post" action="registro.php" onsubmit="return validarRegistro()">
        <p>
            <label>Nombre *:</label><br>
            <input type="text" name="nombre" id="nombre" value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
        </p>
        <p>
            <label>Apellido Paterno *:</label><br>
            <input type="text" name="apellido_p" id="apellido_p" value="<?php echo isset($_POST['apellido_p']) ? htmlspecialchars($_POST['apellido_p']) : ''; ?>">
        </p>
        <p>
            <label>Apellido Materno:</label><br>
            <input type="text" name="apellido_m" id="apellido_m" value="<?php echo isset($_POST['apellido_m']) ? htmlspecialchars($_POST['apellido_m']) : ''; ?>">
        </p>
        <p>
            <label>Edad *:</label><br>
            <input type="number" name="edad" id="edad" min="18" max="99" value="<?php echo isset($_POST['edad']) ? $_POST['edad'] : ''; ?>">
        </p>
        <p>
            <label>Sexo *:</label><br>
            <select name="sexo" id="sexo">
                <option value="">Seleccionar</option>
                <option value="M" <?php echo (isset($_POST['sexo']) && $_POST['sexo']=='M') ? 'selected' : ''; ?>>Masculino</option>
                <option value="F" <?php echo (isset($_POST['sexo']) && $_POST['sexo']=='F') ? 'selected' : ''; ?>>Femenino</option>
            </select>
        </p>
        <p>
            <label>Correo electrónico *:</label><br>
            <input type="email" name="email" id="email" value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </p>
        <p>
            <label>Teléfono:</label><br>
            <input type="text" name="telefono" id="telefono" value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>">
        </p>
        <p>
            <label>Contraseña *:</label><br>
            <input type="password" name="password" id="password">
        </p>
        <p>
            <label>Confirmar contraseña *:</label><br>
            <input type="password" name="confirm_password" id="confirm_password">
        </p>
        <p>
            <button type="submit">Registrarse</button>
            <a href="login.php">¿Ya tienes cuenta? Inicia sesión</a>
        </p>
    </form>
<?php endif; ?>

<?php include 'footer.php'; ?>