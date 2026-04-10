<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regiomecasa Panel de administración</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans leading-normal tracking-normal">
    
    <header class="bg-white border-b border-gray-200 shadow-sm">
        <div class="container mx-auto flex flex-wrap p-4 flex-col md:flex-row items-center">
            
            <a href="index.php" class="flex title-font font-medium items-center text-gray-900 mb-4 md:mb-0">
                <img src="../images/regiomecasalogo.png" alt="Regiomecasa" class="w-40">
            </a>

            <nav class="md:ml-auto flex flex-wrap items-center text-base justify-center space-x-2">
                <a href="index.php"     class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Inicio Admin</a>
                <a href="pedidos.php"   class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Pedidos</a>
                <a href="productos.php" class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Productos</a>
                <a href="categorias.php"class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Categorías</a>
                <a href="unidades.php"  class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Unidades</a>
                <a href="marcas.php"    class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Marcas</a>
                <a href="usuarios.php"  class="px-3 py-2 rounded-md text-slate-700 hover:text-blue-600 hover:bg-blue-50 transition font-medium">Usuarios</a>
                
                <a href="../logout.php" class="ml-4 bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition shadow-sm text-sm font-semibold">Salir</a>
            </nav>
        </div>
    </header>

    <main class="container mx-auto mt-10 px-4">