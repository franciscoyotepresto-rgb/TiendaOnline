<?php
require_once '../config.php';
requireCliente();

$usuario_id = $_SESSION['user_id'];
$error = '';
$mensaje = '';

 $id = intval($_GET['delete']);
    // Verificar que la dirección pertenezca al usuario
    $stmt = $conn->prepare("SELECT id_direccion FROM direcciones WHERE id_direccion = ? AND id_usuario = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $delete = $conn->prepare("DELETE FROM direcciones WHERE id_direccion = ?");
        $delete->bind_param("i", $id);
        if ($delete->execute()) {
            $_SESSION['mensaje_dir'] = "Dirección eliminada correctamente.";
            $_SESSION['mensaje_tipo_dir'] = 'exito';
        } else {
            $_SESSION['mensaje_dir'] = "Error al eliminar.";
            $_SESSION['mensaje_tipo_dir'] = 'error';
        }
    } else {
        $_SESSION['mensaje_dir'] = "No tienes permiso para eliminar esta dirección.";
        $_SESSION['mensaje_tipo_dir'] = 'error';
    }
    header('Location: direcciones.php');
    exit;
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    // Verificar que la dirección pertenezca al usuario
    $stmt = $conn->prepare("SELECT id_direccion FROM direcciones WHERE id_direccion = ? AND id_usuario = ?");
    $stmt->bind_param("ii", $id, $usuario_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        $delete = $conn->prepare("DELETE FROM direcciones WHERE id_direccion = ?");
        $delete->bind_param("i", $id);
        if ($delete->execute()) {
            $_SESSION['mensaje_dir'] = "Dirección eliminada correctamente.";
            $_SESSION['mensaje_tipo_dir'] = 'exito';
        } else {
            $_SESSION['mensaje_dir'] = "Error al eliminar.";
            $_SESSION['mensaje_tipo_dir'] = 'error';
        }
    } else {
        $_SESSION['mensaje_dir'] = "No tienes permiso para eliminar esta dirección.";
        $_SESSION['mensaje_tipo_dir'] = 'error';
    }
    header('Location: direcciones.php');
    exit;
}

// Obtener direcciones del usuario
$stmt = $conn->prepare("SELECT * FROM direcciones WHERE id_usuario = ? ORDER BY nom_dir");
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();
$direcciones = $result->fetch_all(MYSQLI_ASSOC);

// Mostrar mensajes de sesión
if (isset($_SESSION['mensaje_dir'])) {
    $mensaje = $_SESSION['mensaje_dir'];
    $error = $_SESSION['mensaje_tipo_dir'] === 'error';
    unset($_SESSION['mensaje_dir'], $_SESSION['mensaje_tipo_dir']);
}
?>
<?php include 'header_cliente.php'; ?>

<h2>Mis Direcciones de Envío</h2>

<?php if ($mensaje): ?>
    <div class="mensaje <?php echo $error ? 'error' : 'exito'; ?>">
        <?php echo htmlspecialchars($mensaje); ?>
    </div>
<?php endif; ?>

<p><a href="direccion_form.php" class="btn-agregar">➕ Agregar nueva dirección</a></p>

<table border="1" cellpadding="10">
     <thead>
         <tr>
             <th>Nombre</th>
             <th>Calle</th>
             <th>Colonia</th>
             <th>Ciudad</th>
             <th>CP</th>
             <th>Municipio</th>
             <th>Estado</th>
             <th>Acciones</th>
         </tr>
     </thead>
     <tbody>
         <?php if (empty($direcciones)): ?>
             <tr><td colspan="8" align="center">No tienes direcciones registradas.</td></tr>
         <?php else: ?>
             <?php foreach ($direcciones as $dir): ?>
             <tr>
                 <td><?php echo htmlspecialchars($dir['nom_dir']); ?></td>
                 <td><?php echo htmlspecialchars($dir['calle']); ?></td>
                 <td><?php echo htmlspecialchars($dir['colonia']); ?></td>
                 <td><?php echo htmlspecialchars($dir['ciudad']); ?></td>
                 <td><?php echo $dir['cod_pos']; ?></td>
                 <td><?php echo htmlspecialchars($dir['municipio']); ?></td>
                 <td><?php echo htmlspecialchars($dir['estado']); ?></td>
                 <td>
                     <a href="direccion_form.php?edit=<?php echo $dir['id_direccion']; ?>">✏️ Editar</a>
                     <a href="direcciones.php?delete=<?php echo $dir['id_direccion']; ?>" 
                        onclick="return confirm('¿Eliminar esta dirección?')">🗑️ Eliminar</a>
                 </td>
             </tr>
             <?php endforeach; ?>
         <?php endif; ?>
     </tbody>
</table>

<p><a href="perfil.php">Volver a mi perfil</a></p>

<?php include 'footer_cliente.php'; ?>