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

        // --- NUEVO BLOQUE DE RESEÑAS ---
        const lista = document.getElementById('listaResenas');
        lista.innerHTML = '<li class="animate-pulse">Cargando opiniones...</li>';

        // Llamada al servidor para obtener likes y reseñas
        fetch('ajax_opiniones.php?id=' + encodeURIComponent(producto.id_producto))
            .then(response => response.json())
            .then(data => {
                document.getElementById('productoLikes').innerText = data.likes || 0;
                document.getElementById('productoDislikes').innerText = data.dislikes || 0;
                
                lista.innerHTML = '';
                if (data.resenas && data.resenas.length > 0) {
                    data.resenas.forEach(r => {
                        const li = document.createElement('li');
                        li.className = "bg-slate-50 p-3 rounded-lg border-l-4 border-blue-500";
                        li.innerHTML = `
                            <div class="flex justify-between mb-1">
                                <span class="font-bold text-slate-700">${r.usuario}</span>
                                <span class="text-[9px] text-slate-400">${r.fecha}</span>
                            </div>
                            <p class="italic text-slate-600">"${r.comentario}"</p>
                        `;
                        lista.appendChild(li);
                    });
                } else {
                    lista.innerHTML = '<li class="text-slate-400 italic">Este producto aún no tiene reseñas.</li>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                lista.innerHTML = '<li>Error al cargar reseñas.</li>';
            });
         // --- FIN BLOQUE RESEÑAS ---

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