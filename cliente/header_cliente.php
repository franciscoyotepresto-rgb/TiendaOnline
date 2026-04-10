<?php
require_once '../config.php';
requireCliente();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Cuenta - Regiomecasa</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <header>
        <a href="index.php">
            <img src="../images/regiomecasalogo.png" alt="Regiomecasa" class="logo">
        </a>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="perfil.php">Mi Perfil</a>
            <a href="pedidos.php">Mis Pedidos</a>
            <a href="../productos.php">Productos</a>
            <a href="../cart.php">Carrito</a>
            <a href="../logout.php">Cerrar sesión</a>
        </nav>
    </header>
    <main>