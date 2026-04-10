<?php
error_reporting(0);
ob_clean();
header('Content-Type: application/json');

require_once 'config.php';

// Incluir PHPMailer
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'librerias/PHPMailer/src/Exception.php';
require 'librerias/PHPMailer/src/PHPMailer.php';
require 'librerias/PHPMailer/src/SMTP.php';

if (!function_exists('isAdmin') || !isAdmin()) {
    echo json_encode(['success' => false, 'error' => 'No autorizado']);
    exit;
}

$id_pedido = intval($_POST['id_pedido'] ?? 0);
$nuevo_estatus = trim($_POST['estatus'] ?? '');

$estatus_validos = ['Abierto', 'En preparación', 'En ruta', 'Entregado', 'Devuelto', 'Cerrado'];

if ($id_pedido <= 0 || !in_array($nuevo_estatus, $estatus_validos, true)) {
    echo json_encode(['success' => false, 'error' => 'Datos inválidos']);
    exit;
}

// Verificar que el pedido existe y obtener el email del cliente
$check = $conn->prepare("SELECT id_pedido, customer_email FROM pedidos WHERE id_pedido = ?");
$check->bind_param("i", $id_pedido);
$check->execute();
$result = $check->get_result();
$pedido = $result->fetch_assoc();
if (!$pedido) {
    echo json_encode(['success' => false, 'error' => 'Pedido no existe']);
    exit;
}
$check->close();

// Insertar nuevo estado
$stmt = $conn->prepare("INSERT INTO estatus (id_pedido, descripcion) VALUES (?, ?)");
$stmt->bind_param("is", $id_pedido, $nuevo_estatus);
if (!$stmt->execute()) {
    echo json_encode(['success' => false, 'error' => $stmt->error]);
    exit;
}
$stmt->close();

// --- Envío de correo al cliente ---
$correo_enviado = false;
$mail_error = '';
$email_cliente = $pedido['customer_email'];

if (!empty($email_cliente)) {
    $mail = new PHPMailer(true);
    try {
        // Configuración SMTP (misma que en checkout)
        $mail->isSMTP();
        $mail->Host       = 'neocp2.neoclan.net.mx'; 
        $mail->Username   = 'francisco.moreno@regiomecasa.com.mx';     
        $mail->Password   = 'frcmcsa0420';            
        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; 
        $mail->Port       = 465; // Si se usa SMTPS el puerto es 465, si se usa STARTTLS es 587 
        $mail->CharSet = 'UTF-8';
        $mail->Encoding = 'base64'; 
        // Remitente y destinatario
        $mail->setFrom('francisco.moreno@regiomecasa.com.mx', 'Regiomecasa');
        $mail->addAddress($email_cliente);
        $mail->isHTML(true);
        $mail->Subject = "Actualización de tu pedido #$id_pedido";

        // Cuerpo del correo
        $cuerpo = "
        <html>
        <head><meta charset='UTF-8'></head>
        <body>
            <h2>Hola,</h2>
            <p>Te informamos que el estado de tu pedido <strong>#$id_pedido</strong> ha cambiado a:</p>
            <p style='font-size:1.2em; color:#007bff;'><strong>$nuevo_estatus</strong></p>
            <p>Puedes consultar el detalle de tu pedido en tu <a href='https://tiendaonline.frankomoreno.com/cliente/pedidos.php'>panel de cliente</a>.</p>
            <p>Gracias por confiar en nosotros.</p>
            <p>Saludos,<br>Tienda Materiales</p>
        </body>
        </html>";

        $mail->Body = $cuerpo;
        $mail->send();
        $correo_enviado = true;
    } catch (Exception $e) {
        $mail_error = $mail->ErrorInfo;
        error_log("Error enviar correo cambio estado: " . $mail_error);
    }
}

// Respuesta JSON (con la info del correo, por si se ocupa)
echo json_encode([
    'success' => true,
    'email_sent' => $correo_enviado,
    'email_error' => $mail_error ?: null
]);
?>