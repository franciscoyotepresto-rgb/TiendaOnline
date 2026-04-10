<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';
requireLogin();

// Incluir PHPMailer 

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'librerias/PHPMailer/src/Exception.php';
require 'librerias/PHPMailer/src/PHPMailer.php';
require 'librerias/PHPMailer/src/SMTP.php';

// Verificar carrito
$items = carritoObtener();
if (empty($items)) {
    header('Location: productos.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Obtener direcciones del usuario
$direcciones = [];
$stmt = $conn->prepare("SELECT * FROM direcciones WHERE id_usuario = ?");
if ($stmt) {
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $direcciones = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
}

// Obtener formas de pago
$formas_pago = [];
$stmt = $conn->query("SELECT * FROM formas_pago");
if ($stmt) {
    $formas_pago = $stmt->fetch_all(MYSQLI_ASSOC);
}

// obtener métodos de envío
$metodos_envio = [];
$stmt = $conn->query("SELECT * FROM metodo_envio");
if ($stmt) {
    $metodos_envio = $stmt->fetch_all(MYSQLI_ASSOC);
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
      $id_forma_pago = intval($_POST['forma_pago']);
      $id_metodo_envio = intval($_POST['metodo_envio']);
    
    $direccion_id = isset($_POST['direccion_id']) ? intval($_POST['direccion_id']) : 0;
    $usar_existente = isset($_POST['usar_existente']) && $_POST['usar_existente'] == '1';
    
    $calle = $colonia = $ciudad = $municipio = $estado = '';
    $cod_pos = 0;
    
    if ($usar_existente && $direccion_id > 0) {
        // Usar dirección guardada
        $dir_stmt = $conn->prepare("SELECT calle, colonia, ciudad, cod_pos, municipio, estado FROM direcciones WHERE id_direccion = ? AND id_usuario = ?");
        if ($dir_stmt) {
            $dir_stmt->bind_param("ii", $direccion_id, $user_id);
            $dir_stmt->execute();
            $dir = $dir_stmt->get_result()->fetch_assoc();
            if ($dir) {
                $calle = $dir['calle'];
                $colonia = $dir['colonia'];
                $ciudad = $dir['ciudad'];
                $cod_pos = $dir['cod_pos'];
                $municipio = $dir['municipio'];
                $estado = $dir['estado'];
            }
            $dir_stmt->close();
        }
    } else {
        // Usar dirección manual
        $calle = trim($_POST['calle']);
        $colonia = trim($_POST['colonia']);
        $ciudad = trim($_POST['ciudad']);
        $cod_pos = intval($_POST['cod_pos']);
        $municipio = trim($_POST['municipio']);
        $estado = trim($_POST['estado']);
    }
    
    // Validaciones
    if (empty($name) || empty($email) || empty($phone) || empty($calle) || empty($colonia) || empty($ciudad) || empty($cod_pos) || empty($municipio) || empty($estado)) {
        $error = 'Todos los campos son obligatorios.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo electrónico no válido.';
     } elseif ($id_forma_pago <= 0) {
        $error = 'Selecciona un método de pago.';  
     } 
     elseif ($id_metodo_envio <= 0) {
        $error = 'Selecciona un método de envío.';
     }
     else {
        // Calcular total
        $total = 0;
        foreach ($items as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        
        // Insertar pedido
        $stmt = $conn->prepare("INSERT INTO pedidos (id_usuario, customer_name, customer_email, customer_phone, total, id_forma_pago, id_metodo_envio) VALUES (?, ?, ?, ?, ?, ?, ?)");
        if (!$stmt) {
            die("Error prepare pedido: " . $conn->error);
        }
        $stmt->bind_param("isssdii", $user_id, $name, $email, $phone, $total, $id_forma_pago, $id_metodo_envio);
        if (!$stmt->execute()) {
            die("Error insert pedido: " . $stmt->error);
        }
        $pedido_id = $stmt->insert_id;
        $stmt->close();
        
        //Actualizar la tabla estatus
        $stmt_status = $conn->prepare("INSERT INTO estatus (id_pedido, descripcion) VALUES (?, 'Abierto')");
        $stmt_status->bind_param("i", $pedido_id);
        $stmt_status->execute();
        $stmt_status->close();

        // Insertar items
        $stmt_item = $conn->prepare("INSERT INTO pedidos_items (id_pedido, id_producto, cantidad, precio_unitario) VALUES (?, ?, ?, ?)");
        if (!$stmt_item) {
            die("Error prepare items: " . $conn->error);
        }
        foreach ($items as $id => $item) {
            $stmt_item->bind_param("isid", $pedido_id, $id, $item['quantity'], $item['price']);
            if (!$stmt_item->execute()) {
                die("Error insert item: " . $stmt_item->error);
            }
        }
        $stmt_item->close();

                // Obtener la forma  de pago para el correo
        $nombre_pago = '';
        foreach ($formas_pago as $fp) {
            if ($fp['id_forma'] == $id_forma_pago) {
                $nombre_pago = $fp['nombre'];
                break;
            }
        }
        

        // Obtener método de envío para el correo
        $nombre_envio = '';
        foreach ($metodos_envio as $me) {
            if ($me['id_envio'] == $id_metodo_envio) {
                $nombre_envio = $me['nombre'];
                break;
            }
        }

        // --- Envío de correo con PHPMailer ---
        $mail = new PHPMailer(true);
        $correo_enviado = false;
        try {
                $mail->isSMTP();
                $mail->Host       = 'mail.regiomecasa.com.mx';          // Servidor SMTP ** Así lo configuro en el Outlook**
                $mail->Host       = 'neocp2.neoclan.net.mx'; // Pero como aquí marca error, uso el nombre que el certificado espera
                $mail->SMTPAuth   = true;
                $mail->Username   = 'francisco.moreno@regiomecasa.com.mx';     // Cuenta de correo
                $mail->Password   = 'frcmcsa0420';           // Contraseña 
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // O intenta con ENCRYPTION_STARTTLS si falla
                $mail->Port       = 465; // Si usas SMTPS el puerto es 465, si usas STARTTLS es 587 
                $mail->CharSet = 'UTF-8';
                $mail->Encoding = 'base64'; // Ayuda a que los clientes de correo no rompan el texto
                // Remitente y destinatario
                $mail->setFrom('francisco.moreno@regiomecasa.com.mx', 'Regiomecasa');
                $mail->addAddress($email, $name);

                // Contenido HTML
                $mail->isHTML(true);
                $mail->Subject = "Confirmación de pedido #$pedido_id - Regiomecasa";
            
            $cuerpo = "
            <html>
            <head><meta charset='UTF-8'></head>
            <body>
                <h2>Gracias por tu compra, $name</h2>
                <p>Pedido #$pedido_id</p>
                <p>Fecha: " . date('d/m/Y H:i') . "</p>
                <h3>Productos</h3>
                <table border='1' cellpadding='5'>
                    <tr><th>Producto</th><th>Cantidad</th><th>Precio</th><th>Subtotal</th></tr>";
            foreach ($items as $item) {
                $subtotal = $item['price'] * $item['quantity'];
                $cuerpo .= "<tr><td>{$item['name']}</td><td>{$item['quantity']}</td><td>$" . number_format($item['price'],2) . "</td><td>$" . number_format($subtotal,2) . "</td></tr>";
            }
            $cuerpo .= "<tr><td colspan='3' align='right'><strong>Total:</strong></td><td><strong>$" . number_format($total,2) . "</strong></td></tr>";
            $cuerpo .= "</table>
                <h3>Dirección de envío</h3>
                <p>$calle, $colonia, $ciudad, $municipio, $estado, CP $cod_pos</p>
                 <p><strong>Método de pago:</strong> $nombre_pago</p>
                 <p><strong>Método de envío:</strong> $nombre_envio</p>
                <p>Te contactaremos para coordinar la entrega.</p>
                <p>Saludos,<br>Tienda Materiales</p>
            </body>
            </html>";
            
            $mail->Body = $cuerpo;
            $mail->send();
            $correo_enviado = true;
        } catch (Exception $e) {
            error_log("Error enviar correo: " . $mail->ErrorInfo);
        }
        
        // Vaciar carrito
        carritoVaciar();
        
        if ($correo_enviado) {
            $success = "¡Pedido realizado con éxito! Número de pedido: $pedido_id. Hemos enviado un correo de confirmación a $email.";
        } else {
            $success = "¡Pedido realizado con éxito! Número de pedido: $pedido_id. (No se pudo enviar el correo de confirmación, pero tu pedido está registrado).";
        }
    }
}

include 'header.php';
?>

<h2>Finalizar compra</h2>

<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
    <a href="productos.php">Seguir comprando</a>
<?php else: ?>
    <?php if ($error): ?>
        <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>
    
    <!-- Se añade novalidate para desactivar validación nativa -->
    <form method="post" action="checkout.php" id="checkoutForm" novalidate>
        <p>
            <label>Nombre completo:</label><br>
            <input type="text" name="name" required value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($_SESSION['user_nombre']); ?>">
        </p>
        <p>
            <label>Email:</label><br>
            <input type="email" name="email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
        </p>
        <p>
            <label>Teléfono:</label><br>
            <input type="text" name="phone" required value="<?php echo isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : ''; ?>">
        </p>
        
        <?php if (!empty($direcciones)): ?>
        <p>
            <label>Selecciona una dirección guardada:</label><br>
            <select name="direccion_id" id="direccion_id">
                <option value="">-- Usar dirección nueva --</option>
                <?php foreach ($direcciones as $dir): ?>
                <option value="<?php echo $dir['id_direccion']; ?>">
                    <?php echo htmlspecialchars($dir['nom_dir'] . ' - ' . $dir['calle'] . ', ' . $dir['colonia']); ?>
                </option>
                <?php endforeach; ?>
            </select>
            <input type="checkbox" name="usar_existente" value="1" id="usar_existente">
            <label for="usar_existente">Usar dirección seleccionada</label>
        </p>
        <?php endif; ?>
        
        <div id="direccion_manual">
            <h3>Dirección de envío</h3>
            <p>
                <label>Calle y número:</label><br>
                <input type="text" name="calle" id="calle" value="<?php echo isset($_POST['calle']) ? htmlspecialchars($_POST['calle']) : ''; ?>">
            </p>
            <p>
                <label>Colonia:</label><br>
                <input type="text" name="colonia" id="colonia" value="<?php echo isset($_POST['colonia']) ? htmlspecialchars($_POST['colonia']) : ''; ?>">
            </p>
            <p>
                <label>Ciudad:</label><br>
                <input type="text" name="ciudad" id="ciudad" value="<?php echo isset($_POST['ciudad']) ? htmlspecialchars($_POST['ciudad']) : ''; ?>">
            </p>
            <p>
                <label>Código postal:</label><br>
                <input type="number" name="cod_pos" id="cod_pos" value="<?php echo isset($_POST['cod_pos']) ? htmlspecialchars($_POST['cod_pos']) : ''; ?>">
            </p>
            <p>
                <label>Municipio:</label><br>
                <input type="text" name="municipio" id="municipio" value="<?php echo isset($_POST['municipio']) ? htmlspecialchars($_POST['municipio']) : ''; ?>">
            </p>
            <p>
                <label>Estado:</label><br>
                <input type="text" name="estado" id="estado" value="<?php echo isset($_POST['estado']) ? htmlspecialchars($_POST['estado']) : ''; ?>">
            </p>
        </div>
        
         <p>
            <label>Método de pago:</label><br>
            <select name="forma_pago" required>
                <option value="">Seleccionar</option>
                <?php foreach ($formas_pago as $fp): ?>
                <option value="<?php echo $fp['id_forma']; ?>"><?php echo htmlspecialchars($fp['nombre']); ?></option>
                <?php endforeach; ?>
            </select>
        </p>

       <p>
          <label>Método de envío:</label><br>
          <select name="metodo_envio" required>
             <option value="">Seleccionar</option>
             <?php foreach ($metodos_envio as $me): ?>
             <option value="<?php echo $me['id_envio']; ?>"><?php echo htmlspecialchars($me['nombre']); ?></option>
            <?php endforeach; ?>
          </select>
       </p> 

        <p>
            <button type="submit">Confirmar pedido</button>
            <a href="cart.php">Volver al carrito</a>
        </p>
    </form>
    
    <script src="js/checkout.js"></script>
<?php endif; ?>

<?php include 'footer.php'; ?>