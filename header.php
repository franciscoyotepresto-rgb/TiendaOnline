<?php
// header.php - Ahora incluye la configuración y funciones
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regiomecasa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <a href="index.php">
            <img src="images/regiomecasalogo.png" alt="Regiomecasa" class="logo">
        </a>

        <nav>
            <a href="index.php">Inicio</a>
            <a href="productos.php">Productos</a>
            <!-- <a href="cart.php">Carrito (<?php echo isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a> -->
            <a href="cart.php">Carrito (<?php echo carritoCount(); ?>)</a>
            <?php if (isLogged()): ?>
                <span>Bienvenido, <?php echo $_SESSION['user_nombre']; ?></span>
                <?php if (isAdmin()): ?>
                    <a href="admin/">Panel Admin</a>
                <?php else: ?>
                    <a href="cliente/">Mi Cuenta</a>    
                <?php endif; ?>
                <a href="logout.php">Cerrar sesión</a>
            <?php else: ?>
                <a href="login.php">Iniciar sesión</a>
                <a href="registro.php">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>
    <main>