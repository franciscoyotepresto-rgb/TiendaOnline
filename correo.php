 // Incluir PHPMailer (ajusta las rutas)

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'librerias/PHPMailer/src/Exception.php';
require 'librerias/PHPMailer/src/PHPMailer.php';
require 'librerias/PHPMailer/src/SMTP.php';

 
 
 
 // Configuración del servidor SMTP (ajusta a tu proveedor)//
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