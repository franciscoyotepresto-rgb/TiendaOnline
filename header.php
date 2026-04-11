<?php
require_once 'config.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regiomecasa | Materiales de Construcción</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col">
    <header class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center">
                    <a href="index.php">
                        <img src="images/regiomecasalogo.png" alt="Regiomecasa" class="h-12 w-auto">
                    </a>
                </div>

                <nav class="hidden md:flex space-x-8 items-center">
                    <a href="index.php" class="text-gray-600 hover:text-blue-600 font-semibold transition">Inicio</a>
                    <a href="productos.php" class="text-gray-600 hover:text-blue-600 font-semibold transition">Productos</a>
                    
                    <a href="cart.php" class="relative group flex items-center bg-blue-50 px-4 py-2 rounded-full text-blue-700 hover:bg-blue-600 hover:text-white transition">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        <span class="font-bold">Carrito</span>
                        <span class="ml-2 bg-blue-600 text-white text-[10px] px-2 py-0.5 rounded-full group-hover:bg-white group-hover:text-blue-600 transition">
                            <?php echo carritoCount(); ?>
                        </span>
                    </a>

                    <div class="h-6 w-px bg-gray-200 mx-2"></div>

                    <?php if (isLogged()): ?>
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-500">Hola, <strong class="text-gray-800"><?php echo $_SESSION['user_nombre']; ?></strong></span>
                            <?php if (isAdmin()): ?>
                                <a href="admin/" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm font-bold hover:bg-slate-900 transition shadow-sm">Panel Admin</a>
                            <?php else: ?>
                                <a href="cliente/" class="text-blue-600 hover:underline font-bold text-sm">Mi Cuenta</a>    
                            <?php endif; ?>
                            <a href="logout.php" class="p-2 text-gray-400 hover:text-red-500 transition" title="Cerrar sesión">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                            </a>
                        </div>
                    <?php else: ?>
                        <a href="login.php" class="text-gray-700 font-bold hover:text-blue-600 transition">Iniciar sesión</a>
                        <a href="registro.php" class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-blue-700 transition shadow-md shadow-blue-100">Crear cuenta</a>
                    <?php endif; ?>
                </nav>
            </div>
        </div>
    </header>
    <main class="flex-grow container mx-auto px-4 py-12">