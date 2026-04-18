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
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="../style.css">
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
                    <a href="../index.php">
                        <img src="../images/regiomecasalogo.png" alt="Regiomecasa" class="h-10 w-auto">
                    </a>
                </div>

                <nav class="hidden md:flex space-x-8 items-center">
                    <a href="index.php" class="text-gray-600 hover:text-blue-600 font-semibold transition">Resumen</a>
                    <a href="perfil.php" class="text-gray-600 hover:text-blue-600 font-semibold transition">Mi Perfil</a>
                    <a href="pedidos.php" class="text-gray-600 hover:text-blue-600 font-semibold transition">Mis Pedidos</a>
                    
                    <div class="h-6 w-px bg-gray-200 mx-2"></div>
                    
                    <a href="../productos.php" class="text-gray-500 hover:text-slate-800 font-medium text-sm transition flex items-center">
                        Ir a la tienda
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>

                    <a href="../logout.php" class="bg-slate-100 text-slate-600 px-4 py-2 rounded-lg text-sm font-bold hover:bg-red-50 hover:text-red-600 transition">
                        Cerrar Sesión
                    </a>
                </nav>
            </div>
        </div>
    </header>
    <main class="flex-grow container mx-auto px-4 py-12">