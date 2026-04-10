<?php
require_once '../config.php';
requireCliente();

$usuario_id = $_SESSION['user_id'];
$edit = isset($_GET['edit']) ? intval($_GET['edit']) : 0;
$direccion = null;

if ($edit > 0) {
    $stmt = $conn->prepare("SELECT * FROM direcciones WHERE id_direccion = ? AND id_usuario = ?");
    $stmt->bind_param("ii", $edit, $usuario_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $direccion = $result->fetch_assoc();
    if (!$direccion) {
        $_SESSION['mensaje_dir'] = "Dirección no encontrada o no te pertenece.";
        $_SESSION['mensaje_tipo_dir'] = 'error';
        header('Location: direcciones.php');
        exit;
    }
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom_dir = trim($_POST['nom_dir']);
    $calle = trim($_POST['calle']);
    $colonia = trim($_POST['colonia']);
    $ciudad = trim($_POST['ciudad']);
    $cod_pos = intval($_POST['cod_pos']);
    $municipio = trim($_POST['municipio']);
    $estado = trim($_POST['estado']);

    if (empty($nom_dir) || empty($calle) || empty($colonia) || empty($ciudad) || empty($cod_pos) || empty($municipio) || empty($estado)) {
        $error = "Todos los campos son obligatorios.";
    } else {
        if ($edit > 0) {
            // UPDATE: 7 campos a actualizar + 2 condiciones
            $sql = "UPDATE direcciones SET nom_dir=?, calle=?, colonia=?, ciudad=?, cod_pos=?, municipio=?, estado=? WHERE id_direccion=? AND id_usuario=?";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                die("Error prepare UPDATE: " . $conn->error);
            }
            // Tipos: nom_dir(s), calle(s), colonia(s), ciudad(s), cod_pos(i), municipio(s), estado(s), id_direccion(i), id_usuario(i)
            $stmt->bind_param("ssssissii", $nom_dir, $calle, $colonia, $ciudad, $cod_pos, $municipio, $estado, $edit, $usuario_id);
        } else {
            // INSERT: 8 campos
            $sql = "INSERT INTO direcciones (id_usuario, nom_dir, calle, colonia, ciudad, cod_pos, municipio, estado) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            if (!$stmt) {
                die("Error prepare INSERT: " . $conn->error);
            }
            // Tipos: id_usuario(i), nom_dir(s), calle(s), colonia(s), ciudad(s), cod_pos(i), municipio(s), estado(s)
            $stmt->bind_param("issssiss", $usuario_id, $nom_dir, $calle, $colonia, $ciudad, $cod_pos, $municipio, $estado);
        }

        if ($stmt->execute()) {
            $_SESSION['mensaje_dir'] = $edit ? "Dirección actualizada." : "Dirección agregada.";
            $_SESSION['mensaje_tipo_dir'] = 'exito';
            header('Location: direcciones.php');
            exit;
        } else {
            $error = "Error al guardar: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>
<?php include 'header_cliente.php'; ?>

<h2><?php echo $edit ? 'Editar Dirección' : 'Nueva Dirección'; ?></h2>

<?php if ($error): ?>
    <div class="mensaje error"><?php echo htmlspecialchars($error); ?></div>
<?php endif; ?>

<form method="post" action="direccion_form.php<?php echo $edit ? "?edit=$edit" : ''; ?>">
    <p>
        <label>Nombre de la dirección (ej. "Casa", "Oficina"):</label><br>
        <input type="text" name="nom_dir" required maxlength="20" value="<?php echo htmlspecialchars($direccion['nom_dir'] ?? ''); ?>">
    </p>
    <p>
        <label>Calle y número:</label><br>
        <input type="text" name="calle" required maxlength="30" value="<?php echo htmlspecialchars($direccion['calle'] ?? ''); ?>">
    </p>
    <p>
        <label>Colonia:</label><br>
        <input type="text" name="colonia" required maxlength="30" value="<?php echo htmlspecialchars($direccion['colonia'] ?? ''); ?>">
    </p>
    <p>
        <label>Ciudad:</label><br>
        <input type="text" name="ciudad" required maxlength="20" value="<?php echo htmlspecialchars($direccion['ciudad'] ?? ''); ?>">
    </p>
    <p>
        <label>Código postal:</label><br>
        <input type="number" name="cod_pos" required value="<?php echo htmlspecialchars($direccion['cod_pos'] ?? ''); ?>">
    </p>
    <p>
        <label>Municipio:</label><br>
        <input type="text" name="municipio" required maxlength="30" value="<?php echo htmlspecialchars($direccion['municipio'] ?? ''); ?>">
    </p>
    <p>
        <label>Estado:</label><br>
        <input type="text" name="estado" required maxlength="20" value="<?php echo htmlspecialchars($direccion['estado'] ?? ''); ?>">
    </p>
    <p>
        <button type="submit">Guardar dirección</button>
        <a href="direcciones.php">Cancelar</a>
    </p>
</form>

<?php include 'footer_cliente.php'; ?>