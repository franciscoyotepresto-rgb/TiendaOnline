<?php
require_once 'config.php';

// Procesar búsqueda
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// Consulta principal con JOINs
$sql = "SELECT p.*, c.descripcion AS categoria, u.n_corto AS unidad, m.nombre AS marca
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id_categoria
        JOIN unidades u ON p.id_unidad = u.id_unidad
        JOIN marcas m ON p.id_marca = m.id_marca";

if (!empty($buscar)) {
    $sql .= " WHERE p.id_producto LIKE ? 
              OR p.descripcion LIKE ? 
              OR m.nombre LIKE ? 
              OR p.especificaciones LIKE ?";
}
$sql .= " ORDER BY p.descripcion";

$stmt = $conn->prepare($sql);
if (!empty($buscar)) {
    $like = "%$buscar%";
    $stmt->bind_param("ssss", $like, $like, $like, $like);
}
$stmt->execute();
$result = $stmt->get_result();

include 'header.php'; 
?>

<div class="mb-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
        <div>
            <h2 class="text-4xl font-black text-slate-800 mb-2">Nuestro Catálogo</h2>
            <p class="text-slate-500">Explora materiales de alta resistencia para tus proyectos de construcción.</p>
        </div>
        
        <div class="w-full md:w-96">
            <form method="get" class="relative">
                <input type="text" name="buscar" value="<?php echo htmlspecialchars($buscar); ?>" 
                       placeholder="Buscar material, marca o código..." 
                       class="w-full pl-12 pr-4 py-3 bg-white border border-slate-200 rounded-2xl shadow-sm focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-slate-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </span>
            </form>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
    <?php while ($row = $result->fetch_assoc()): ?>
        <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden flex flex-col">
            <div class="relative aspect-square overflow-hidden bg-slate-100">
                <img src="images/<?php echo $row['imagen']; ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
            </div>

            <div class="p-6 flex flex-grow flex-col">
                <span class="text-blue-600 text-[10px] font-bold uppercase tracking-wider"><?php echo htmlspecialchars($row['categoria']); ?></span>
                <h3 class="text-lg font-bold text-slate-800 leading-tight line-clamp-2 mt-1 mb-4"><?php echo htmlspecialchars($row['descripcion']); ?></h3>
                
                <div class="mt-auto">
                    <div class="flex items-baseline gap-1">
                        <span class="text-2xl font-black text-slate-900">$<?php echo number_format($row['precio'], 2); ?></span>
                        <span class="text-xs text-slate-400">/ <?php echo $row['unidad']; ?></span>
                    </div>
                    
                    <div class="grid grid-cols-2 gap-2 mt-6">
                        <button onclick='abrirModal(<?php echo json_encode($row); ?>)' 
                                class="py-2.5 px-4 bg-slate-100 text-slate-700 rounded-xl font-bold text-sm hover:bg-slate-200 transition">
                            Detalles
                        </button>
                        <a href="cart.php?add=<?php echo urlencode($row['id_producto']); ?>" 
                           class="py-2.5 px-4 bg-blue-600 text-white rounded-xl font-bold text-sm hover:bg-blue-700 transition text-center shadow-lg shadow-blue-100">
                            Añadir
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</div>

<div id="modalProducto" class="fixed inset-0 z-[60] hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="cerrarModal()"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        
        <div class="inline-block align-bottom bg-white rounded-3xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
            <div class="sm:flex">
                <div class="sm:w-1/2 bg-slate-50 flex items-center justify-center p-8">
                    <img id="modalImagen" src="" class="max-w-full h-auto rounded-xl shadow-sm">
                </div>
                <div class="sm:w-1/2 p-8 md:p-12">
                    <span id="modalCategoria" class="text-blue-600 text-xs font-black uppercase tracking-widest"></span>
                    <h2 id="modalNombre" class="text-3xl font-black text-slate-800 mt-2 mb-6 leading-tight"></h2>
                    
                    <div class="space-y-4 mb-8">
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span class="text-slate-400 text-sm font-medium">Marca</span>
                            <span id="modalMarca" class="font-bold text-slate-700"></span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span class="text-slate-400 text-sm font-medium">Precio Unitario</span>
                            <span class="font-black text-slate-900 text-xl">$<span id="modalPrecio"></span> <small class="text-xs text-slate-400">/ <span id="modalUnidad"></span></small></span>
                        </div>
                        <div class="flex justify-between border-b border-slate-100 pb-2">
                            <span class="text-slate-400 text-sm font-medium">Existencia</span>
                            <span id="modalExistencia" class="font-bold text-green-600"></span>
                        </div>
                    </div>

                    <div class="mb-10">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Especificaciones Técnicas</h4>
                        <p id="modalEspecificaciones" class="text-slate-600 text-sm leading-relaxed bg-slate-50 p-4 rounded-xl border border-slate-100"></p>
                    </div>
                    <div class="mb-6">
                        <h4 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-3">Opiniones de clientes</h4>
                        <div class="flex items-center gap-4 mb-4 bg-slate-50 p-3 rounded-xl border border-slate-100">
                            <div class="flex items-center gap-1">
                                <span class="text-blue-600">👍</span>
                                <span id="productoLikes" class="font-bold text-slate-700 text-sm">0</span>
                            </div>
                            <div class="flex items-center gap-1">
                                <span class="text-red-500">👎</span>
                                <span id="productoDislikes" class="font-bold text-slate-700 text-sm">0</span>
                            </div>
                        </div>
                        
                        <div id="productoResenas" class="max-h-40 overflow-y-auto space-y-3 pr-2 custom-scrollbar">
                            <ul id="listaResenas" class="text-xs text-slate-500 space-y-2">
                                </ul>
                        </div>
                    </div>

                    <a href="#" id="modalCarritoLink" class="block w-full bg-blue-600 hover:bg-blue-700 text-white text-center py-4 rounded-2xl font-black transition-all shadow-xl shadow-blue-100">
                        AÑADIR AL CARRITO
                    </a>
                    <button onclick="cerrarModal()" class="block w-full mt-4 text-slate-400 text-xs font-bold hover:text-slate-600 transition uppercase tracking-widest">
                        Cerrar Ventana
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="js/productos.js"></script>
<?php include 'footer.php'; ?>