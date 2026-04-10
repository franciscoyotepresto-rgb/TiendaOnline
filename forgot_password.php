<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'librerias/PHPMailer/src/Exception.php';
require 'librerias/PHPMailer/src/PHPMailer.php';
require 'librerias/PHPMailer/src/SMTP.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'config.php';

if (isLogged()) {
    header('Location: index.php');
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);

    if (empty($email)) {
        $error = 'Ingresa tu correo electrónico.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Correo no válido.';
    } else {
        // Verificar si el correo existe
        $stmt = $conn->prepare("SELECT idUsuario FROM usuarios WHERE Email = ?");
        if (!$stmt) {
            die("Error prepare: " . $conn->error);
        }
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows == 0) {
            $error = 'No existe una cuenta con ese correo.';
        } else {
            $stmt->bind_result($user_id);
            $stmt->fetch();
            $stmt->close();

            // Generar código de 6 dígitos
            $code = rand(100000, 999999);
            $expires = date('Y-m-d H:i:s', strtotime('+1 hour'));

            // Guardar en la base de datos
            $insert = $conn->prepare("INSERT INTO recuperacion (user_id, code, expires_at) VALUES (?, ?, ?)");
            if (!$insert) {
                die("Error prepare insert: " . $conn->error);
            }
            $insert->bind_param("iss", $user_id, $code, $expires);
            if (!$insert->execute()) {
                die("Error execute insert: " . $insert->error);
            }
            $insert->close();

            // Enviar correo con PHPMailer
// Incluir PHPMailer (ajusta las rutas)




            $mail = new PHPMailer(true);
            $enviado = false;
            try {
                $mail->isSMTP();
               $mail->Host       = 'neocp2.neoclan.net.mx'; // Pero como aquí marca error, uso el nombre que el certificado espera
                $mail->SMTPAuth   = true;
                $mail->Username   = 'francisco.moreno@regiomecasa.com.mx';     // Cuenta de correo
                $mail->Password   = 'frcmcsa0420';           // Contraseña 
                $mail->SMTPSecure = 'tls';

                $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // O intenta con ENCRYPTION_STARTTLS si falla
                $mail->Port       = 465; // Si usas SMTPS el puerto es 465, si usas STARTTLS es 587 
                $mail->CharSet = 'UTF-8';
                $mail->Encoding = 'base64'; // Ayuda a que los clientes de correo no rompan el texto
                // Remitente y destinatario
                $mail->setFrom('francisco.moreno@regiomecasa.com.mx', 'Regiomecasa');

                $mail->addAddress($email);
                $mail->isHTML(true);
                $mail->Subject = 'Recuperación de contraseña';
                $mail->Body = "
                    <h2>Recuperación de contraseña</h2>
                    <p>Hemos recibido una solicitud para restablecer tu contraseña.</p>
                    <p>Tu código de verificación es: <strong>$code</strong></p>
                    <p>Este código expirará en 1 hora.</p>
                    <p>Si no solicitaste esto, ignora este mensaje.</p>
                    <p><a href='https://tiendaonline.frankomoreno.com/reset_password.php'>Haz clic aquí para restablecer tu contraseña</a></p>
                ";
                $mail->send();
                $success = "Se ha enviado un código de recuperación a tu correo. Revisa tu bandeja de entrada.";
            } catch (Exception $e) {
                $error = "Error al enviar el correo. Intenta más tarde.";
                error_log("Error enviar recuperación: " . $mail->ErrorInfo);
            }
        }
    }
}

include 'header.php';
?>
<h2>Recuperar contraseña</h2>
<?php if ($error): ?>
    <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
<?php endif; ?>
<?php if ($success): ?>
    <p style="color:green;"><?php echo htmlspecialchars($success); ?></p>
<?php else: ?>
    <form method="post">
        <p>
            <label>Correo electrónico:</label><br>
            <input type="email" name="email" required>
        </p>
        <button type="submit">Enviar código</button>
        <a href="login.php">Volver al inicio de sesión</a>
    </form>
<?php endif; ?>
<?php include 'footer.php'; ?>