<?php
require_once 'config.php';
requireLogin(); // Solo usuarios logueados

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: productos.php');
    exit;
}

$buscar = isset($_POST['buscar']) ? trim($_POST['buscar']) : '';

// Construir consulta con filtro si existe
$sql = "SELECT p.id_producto, p.descripcion, c.descripcion AS categoria, u.n_corto AS unidad, m.nombre AS marca, p.precio, p.existencia, p.porcentaje_iva
        FROM productos p 
        JOIN categorias c ON p.id_categoria = c.id_categoria 
        JOIN unidades u ON p.id_unidad = u.id_unidad
        JOIN marcas m ON p.id_marca = m.id_marca";
$params = [];
$types = "";

if (!empty($buscar)) {
    $sql .= " WHERE p.id_producto LIKE ? OR p.descripcion LIKE ? OR p.marca LIKE ? OR p.especificaciones LIKE ?";
    $like = "%$buscar%";
    $params = [$like, $like, $like, $like];
    $types = "ssss";
}

$sql .= " ORDER BY p.id_producto";

$stmt = $conn->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Generar contenido CSV (formato .xls)
$filename = "productos_" . date('Ymd_His') . ".xls";
$output = fopen('php://temp', 'w');
fprintf($output, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8

// Encabezados
fputcsv($output, ['Código', 'Descripción', 'Unidad', 'Marca', 'Precio', 'Existencia'], "\t");

// Datos
while ($row = $result->fetch_assoc()) {
    fputcsv($output, [
        $row['id_producto'],
        $row['descripcion'],
        $row['unidad'],
        $row['marca'],
        number_format($row['precio'], 2),
        $row['existencia']
    ], "\t");
}

rewind($output);
$csvContent = stream_get_contents($output);
fclose($output);

// Enviar correo con PHPMailer
//require_once 'libs/PHPMailer/src/Exception.php';
//require_once 'libs/PHPMailer/src/PHPMailer.php';
//require_once 'libs/PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
require 'librerias/PHPMailer/src/Exception.php';
require 'librerias/PHPMailer/src/PHPMailer.php';
require 'librerias/PHPMailer/src/SMTP.php';


$mail = new PHPMailer(true);
$enviado = false;
$mensaje = '';

try {
    // Configuración SMTP (ajusta según tu proveedor)
    $mail->isSMTP();
    $mail->Host       = 'neocp2.neoclan.net.mx';
    $mail->SMTPAuth   = true;
    $mail->Username   = 'francisco.moreno@regiomecasa.com.mx';
    $mail->Password   = 'frcmcsa0420'; // Usa contraseña de aplicación
    $mail->SMTPSecure = 'tls';
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // O intentar con ENCRYPTION_STARTTLS si falla
    $mail->Port       = 465;
    $mail->CharSet    = 'UTF-8';

    $mail->setFrom('francisco.moreno@regiomecasa.com.mx', 'Regiomecasa');
    $mail->addAddress($_SESSION['user_email']); // Email del usuario
    $mail->Subject = 'Lista de productos solicitada';
    $mail->Body = "Hola {$_SESSION['user_nombre']},\n\nAdjunto encontrarás la lista de productos solicitada.\n\nSaludos,\nTienda Materiales";

    // Adjuntar archivo
    $mail->addStringAttachment($csvContent, $filename, 'base64', 'application/vnd.ms-excel');

    $mail->send();
    $enviado = true;
    $mensaje = "La lista ha sido enviada a tu correo.";
} catch (Exception $e) {
    $mensaje = "Error al enviar el correo: " . $mail->ErrorInfo;
    error_log("Error enviar_lista: " . $mail->ErrorInfo);
}

// Guardar mensaje en sesión y redirigir
$_SESSION['mensaje_lista'] = $mensaje;
$_SESSION['mensaje_tipo'] = $enviado ? 'exito' : 'error';
header('Location: productos.php');
exit;