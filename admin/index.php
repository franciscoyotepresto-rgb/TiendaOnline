<?php 
require_once '../config.php';
requireAdmin();

// Consultas (se mantienen igual)
$total_pedidos = $conn->query("SELECT COUNT(*) FROM pedidos")->fetch_row()[0];
$total_clientes = $conn->query("SELECT COUNT(*) FROM usuarios WHERE id_rol=2")->fetch_row()[0];
$total_productos = $conn->query("SELECT COUNT(*) FROM productos")->fetch_row()[0];

include 'header_admin.php'; 
?>

<h2 class="text-3xl font-bold text-gray-800 mb-8">Panel de Administración</h2>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    
    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-blue-500">
        <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Pedidos</h3>
        <p class="text-3xl font-bold text-gray-800"><?php echo $total_pedidos; ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-green-500">
        <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Clientes</h3>
        <p class="text-3xl font-bold text-gray-800"><?php echo $total_clientes; ?></p>
    </div>

    <div class="bg-white p-6 rounded-xl shadow-sm border-l-4 border-orange-500">
        <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Productos</h3>
        <p class="text-3xl font-bold text-gray-800"><?php echo $total_productos; ?></p>
    </div>

</div>

<div class="flex space-x-4">
    <a href="pedidos.php" class="text-blue-600 hover:underline font-medium">Ver todos los pedidos &rarr;</a>
    <span class="text-gray-300">|</span>
    <a href="productos.php" class="text-blue-600 hover:underline font-medium">Gestionar inventario &rarr;</a>
</div>

<?php include 'footer_admin.php'; ?>