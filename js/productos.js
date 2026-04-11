// js/productos.js
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('modalProducto');
    
    // Función global para abrir el modal
    window.abrirModal = function(producto) {
        if (!modal) return;

        // 1. Llenar los datos de texto
        document.getElementById('modalNombre').innerText = producto.descripcion;
        document.getElementById('modalImagen').src = 'images/' + producto.imagen;
        document.getElementById('modalMarca').innerText = producto.marca;
        document.getElementById('modalCategoria').innerText = producto.categoria;
        document.getElementById('modalPrecio').innerText = parseFloat(producto.precio).toFixed(2);
        document.getElementById('modalUnidad').innerText = producto.unidad;
        document.getElementById('modalExistencia').innerText = producto.existencia + ' ' + producto.unidad;
        
        const specs = producto.especificaciones ? producto.especificaciones : "Sin especificaciones adicionales.";
        document.getElementById('modalEspecificaciones').innerText = specs;

        // 2. CORRECCIÓN CLAVE: Configurar el enlace del carrito
        // Usamos exactamente el mismo parámetro 'add' que funciona en la tarjeta
        const btnCarrito = document.getElementById('modalCarritoLink');
        if (btnCarrito) {
            btnCarrito.href = 'cart.php?add=' + encodeURIComponent(producto.id_producto);
        }

        // 3. Mostrar el modal
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    };

    // Función para cerrar
    window.cerrarModal = function() {
        if (!modal) return;
        modal.classList.add('hidden');
        document.body.style.overflow = 'auto';
    };

    // Cerrar al hacer clic fuera o presionar Escape
    window.addEventListener('click', (e) => { if (e.target === modal) cerrarModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === "Escape") cerrarModal(); });
});