<?php
require_once 'config.php';

// Procesar búsqueda
$buscar = isset($_GET['buscar']) ? trim($_GET['buscar']) : '';

// Construir consulta principal con JOIN a categorías, unidades y marcas
$sql = "SELECT p.id_producto, p.descripcion, p.precio, p.existencia, p.porcentaje_iva, p.imagen,
               p.especificaciones, p.id_categoria, p.id_unidad, p.id_marca,
               c.descripcion AS categoria, u.n_corto AS unidad, m.nombre AS marca
        FROM productos p
        JOIN categorias c ON p.id_categoria = c.id_categoria
        JOIN unidades u ON p.id_unidad = u.id_unidad
        JOIN marcas m ON p.id_marca = m.id_marca";

$params = [];
$types = "";

if (!empty($buscar)) {
    $sql .= " WHERE p.id_producto LIKE ? 
              OR p.descripcion LIKE ? 
              OR m.nombre LIKE ? 
              OR p.especificaciones LIKE ?";
    $like = "%$buscar%";
    $params = [$like, $like, $like, $like];
    $types = "ssss";
}

$sql .= " ORDER BY p.id_producto";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("Error en prepare: " . $conn->error);
}
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Obtener todas las imágenes extra de una sola vez
$extraImages = [];
if ($conn->query("SHOW TABLES LIKE 'producto_imagenes'")->num_rows > 0) {
    $imgQuery = "SELECT id_producto, imagen FROM producto_imagenes ORDER BY orden, id";
    $imgRes = $conn->query($imgQuery);
    while ($row = $imgRes->fetch_assoc()) {
        $extraImages[$row['id_producto']][] = $row['imagen'];
    }
}

include 'header.php';
?>

<h2>Productos disponibles</h2>

<?php
if (isset($_SESSION['mensaje_lista'])) {
    $tipo = $_SESSION['mensaje_tipo'] ?? 'exito';
    echo "<div class='mensaje $tipo'>" . htmlspecialchars($_SESSION['mensaje_lista']) . "</div>";
    unset($_SESSION['mensaje_lista'], $_SESSION['mensaje_tipo']);
}
?>

<!-- Formulario de búsqueda -->
<form method="get" action="productos.php" class="search-form">
    <input type="text" name="buscar" placeholder="Buscar productos por código, descripción, marca o especificaciones..."
           value="<?php echo htmlspecialchars($buscar); ?>">
    <button type="submit">🔍 Buscar</button>
    <?php if (!empty($buscar)): ?>
        <a href="productos.php" class="btn-limpiar">Limpiar</a>
    <?php endif; ?>
</form>

<?php if (isLogged()): ?>
    <form method="post" action="enviar_lista.php" class="inline-form">
        <input type="hidden" name="buscar" value="<?php echo htmlspecialchars($buscar); ?>">
        <button type="submit" class="btn-lista">📧 Obtener lista por correo</button>
    </form>
<?php endif; ?>

<div class="productos">
    <?php if ($result->num_rows == 0): ?>
        <p>No se encontraron productos.</p>
    <?php else: ?>
        <?php while ($row = $result->fetch_assoc()): 
            $productId = $row['id_producto'];
            $mainImage = $row['imagen'];
            $extra = isset($extraImages[$productId]) ? $extraImages[$productId] : [];
        ?>
            <div class="producto" data-id="<?php echo $productId; ?>" 
                 data-nombre="<?php echo htmlspecialchars($row['descripcion']); ?>"
                 data-codigo="<?php echo $productId; ?>"
                 data-marca="<?php echo htmlspecialchars($row['marca']); ?>"
                 data-categoria="<?php echo htmlspecialchars($row['categoria']); ?>"
                 data-precio="<?php echo $row['precio']; ?>"
                 data-existencia="<?php echo $row['existencia']; ?>"
                 data-unidad="<?php echo htmlspecialchars($row['unidad']); ?>"
                 data-iva="<?php echo $row['porcentaje_iva']; ?>"
                 data-especificaciones="<?php echo htmlspecialchars($row['especificaciones']); ?>"
                 data-imagen="<?php echo $mainImage; ?>"
                 data-imagenes-extra="<?php echo htmlspecialchars(json_encode($extra)); ?>">
                <img src="images/<?php echo htmlspecialchars($mainImage); ?>" alt="<?php echo htmlspecialchars($row['descripcion']); ?>" class="producto-imagen" style="cursor:pointer;" width="150">
                <h3><?php echo htmlspecialchars($row['descripcion']); ?></h3>
                <p><strong>Código:</strong> <?php echo $productId; ?></p>
                <p><strong>Marca:</strong> <?php echo htmlspecialchars($row['marca']); ?></p>
                <p><strong>Precio:</strong> $<?php echo number_format($row['precio'], 2); ?> + IVA (<?php echo $row['porcentaje_iva']; ?>%) <strong>por <?php echo htmlspecialchars($row['unidad']); ?></strong></p>
                <p><strong>Existencia:</strong> <?php echo $row['existencia']; ?> <?php echo htmlspecialchars($row['unidad']); ?></p>
                <a href="cart.php?add=<?php echo urlencode($productId); ?>" class="btn-carrito">Añadir al carrito</a>
            </div>
        <?php endwhile; ?>
    <?php endif; ?>
</div>

<!-- Modal de detalles del producto -->
<div id="productModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <div class="modal-body">
            <div class="modal-gallery">
                <div class="thumbnail-list" id="thumbnailList"></div>
                <div class="main-image">
                    <img id="modalMainImage" src="" alt="Producto">
                </div>
            </div>
            <div class="modal-info">
                <h2 id="modalNombre"></h2>
                <p><strong>Código:</strong> <span id="modalCodigo"></span></p>
                <p><strong>Marca:</strong> <span id="modalMarca"></span></p>
                <p><strong>Categoría:</strong> <span id="modalCategoria"></span></p>
                <p><strong>Precio:</strong> $<span id="modalPrecio"></span> + IVA (<span id="modalIVA"></span>%) por <span id="modalUnidad"></span></p>
                <p><strong>Existencia:</strong> <span id="modalExistencia"></span> <span id="modalUnidad2"></span></p>
                <div class="specs">
                    <label>Especificaciones:</label>
                    <textarea id="modalEspecificaciones" readonly rows="5"></textarea>
                </div>
                <div class="valoraciones-resenas">
                    <h4>Opiniones del producto</h4>
                    <div class="valoraciones-stats">
                        <span>👍 <span id="productoLikes">0</span></span>
                        <span>👎 <span id="productoDislikes">0</span></span>
                    </div>
                    <div id="productoResenas">
                        <h5>Reseñas recientes</h5>
                        <ul id="listaResenas"></ul>
                    </div>
                </div>
                <a href="#" id="modalCarritoLink" class="btn-carrito-modal">Añadir al carrito</a>
            </div>
        </div>
    </div>
</div>

<script src="js/productos.js"></script>
<?php include 'footer.php'; ?>