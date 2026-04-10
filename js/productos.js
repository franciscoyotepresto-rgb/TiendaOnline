// js/productos.js
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('productModal');
    const closeBtn = document.querySelector('.close');
    const modalMainImage = document.getElementById('modalMainImage');
    const thumbnailList = document.getElementById('thumbnailList');

    // Función para abrir modal con los datos del producto
    function openModal(productDiv) {
        // Obtener datos del dataset
        const nombre = productDiv.dataset.nombre;
        const codigo = productDiv.dataset.codigo;
        const marca = productDiv.dataset.marca;
        const categoria = productDiv.dataset.categoria;
        const precio = parseFloat(productDiv.dataset.precio).toFixed(2);
        const existencia = productDiv.dataset.existencia;
        const unidad = productDiv.dataset.unidad;
        const iva = productDiv.dataset.iva;
        const especificaciones = productDiv.dataset.especificaciones;
        const mainImage = productDiv.dataset.imagen;
        let extraImages = [];
        if (productDiv.dataset.imagenesExtra) {
            extraImages = JSON.parse(productDiv.dataset.imagenesExtra);
        }

        // Llenar datos
        document.getElementById('modalNombre').innerText = nombre;
        document.getElementById('modalCodigo').innerText = codigo;
        document.getElementById('modalMarca').innerText = marca;
        document.getElementById('modalCategoria').innerText = categoria;
        document.getElementById('modalPrecio').innerText = precio;
        document.getElementById('modalExistencia').innerText = existencia;
        document.getElementById('modalUnidad').innerText = unidad;
        document.getElementById('modalUnidad2').innerText = unidad;
        document.getElementById('modalIVA').innerText = iva;
        document.getElementById('modalEspecificaciones').value = especificaciones;
        document.getElementById('modalCarritoLink').href = 'cart.php?add=' + encodeURIComponent(codigo);

       cargarOpiniones(codigo); 

        // Cargar galería
        let allImages = [mainImage, ...extraImages];
        // Limpiar thumbnails
        thumbnailList.innerHTML = '';
        // Mostrar imagen principal
        modalMainImage.src = 'images/' + mainImage;
        modalMainImage.alt = nombre;

        // Crear thumbnails para todas las imágenes
        allImages.forEach((img, index) => {
            const thumb = document.createElement('img');
            thumb.src = 'images/' + img;
            thumb.alt = nombre;
            thumb.classList.add('thumbnail');
            if (index === 0) thumb.classList.add('active');
            thumb.addEventListener('click', function() {
                modalMainImage.src = this.src;
                // Marcar thumbnail activo
                document.querySelectorAll('.thumbnail').forEach(t => t.classList.remove('active'));
                this.classList.add('active');
            });
            thumbnailList.appendChild(thumb);
        });
        // Cargar las opiniones de los productos
       function cargarOpiniones(productoId) {
            fetch(`/ajax_opiniones.php?producto_id=${encodeURIComponent(productoId)}`)
                .then(response => response.json())
                .then(data => {
                    document.querySelector('#productoLikes').innerText = data.likes || 0;
                    document.querySelector('#productoDislikes').innerText = data.dislikes || 0;
                    const lista = document.getElementById('listaResenas');
                    lista.innerHTML = '';
                    if (data.resenas && data.resenas.length > 0) {
                        data.resenas.forEach(r => {
                            const li = document.createElement('li');
                            li.innerHTML = `<strong>${r.usuario}</strong> (${r.fecha}): ${r.comentario}`;
                            lista.appendChild(li);
                        });
                    } else {
                        lista.innerHTML = '<li>No hay reseñas aún.</li>';
                    }
                })
                .catch(error => console.error('Error cargando opiniones:', error));
        }
        // Mostrar modal
        modal.style.display = 'flex';
    }

    // Asignar evento click a todas las imágenes de productos
    const productImages = document.querySelectorAll('.producto-imagen');
    productImages.forEach(img => {
        img.addEventListener('click', function(e) {
            e.preventDefault();
            const productDiv = this.closest('.producto');
            if (productDiv) openModal(productDiv);
        });
    });

    // Cerrar modal
    closeBtn.onclick = function() {
        modal.style.display = 'none';
    };
    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    };
});