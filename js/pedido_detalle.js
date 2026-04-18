document.addEventListener('DOMContentLoaded', function() {
    // ---- Valoraciones (like/dislike) ----
    const likeBtns = document.querySelectorAll('.like-btn');
    const dislikeBtns = document.querySelectorAll('.dislike-btn');

    function enviarValoracion(productoId, pedidoId, valor, btn) {
        if (btn.disabled) return;
        btn.disabled = true;

        fetch('ajax_valorar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `producto_id=${encodeURIComponent(productoId)}&pedido_id=${pedidoId}&valoracion=${valor}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const cell = document.querySelector(`.valoracion-cell[data-producto="${productoId}"][data-pedido="${pedidoId}"]`);
                const likeBtn = cell.querySelector('.like-btn');
                const dislikeBtn = cell.querySelector('.dislike-btn');
                if (valor === 1) {
                    likeBtn.classList.add('active');
                    dislikeBtn.classList.remove('active');
                } else {
                    dislikeBtn.classList.add('active');
                    likeBtn.classList.remove('active');
                }
            } else {
                alert(data.error || 'Error al guardar valoración');
            }
        })
        .catch(error => console.error('Error:', error))
        .finally(() => {
            btn.disabled = false;
        });
    }

    function handleLike(e) {
        e.preventDefault();
        const cell = this.closest('.valoracion-cell');
        const productoId = cell.dataset.producto;
        const pedidoId = cell.dataset.pedido;
        enviarValoracion(productoId, pedidoId, 1, this);
    }

    function handleDislike(e) {
        e.preventDefault();
        const cell = this.closest('.valoracion-cell');
        const productoId = cell.dataset.producto;
        const pedidoId = cell.dataset.pedido;
        enviarValoracion(productoId, pedidoId, -1, this);
    }

    // Eliminar event listeners previos y asignar nuevos
    likeBtns.forEach(btn => {
        btn.removeEventListener('click', handleLike);
        btn.addEventListener('click', handleLike);
    });
    dislikeBtns.forEach(btn => {
        btn.removeEventListener('click', handleDislike);
        btn.addEventListener('click', handleDislike);
    });

    // ---- Reseñas (comentarios) ----
    const modal = document.getElementById('modalResena');
    const closeModal = document.querySelector('.close-resena');
    const guardarBtn = document.getElementById('guardarResenaBtn');
    let currentProducto = null;
    let currentPedido = null;

    function abrirModal(productoId, pedidoId) {
        currentProducto = productoId;
        currentPedido = pedidoId;
        document.getElementById('textoResena').value = '';
        modal.style.display = 'flex';
    }

    document.querySelectorAll('.comentar-btn').forEach(btn => {
        btn.removeEventListener('click', function() {});
        btn.addEventListener('click', function() {
            abrirModal(this.dataset.producto, this.dataset.pedido);
        });
    });

    //closeModal.onclick = () => modal.style.display = 'none';
    //estaba marcando error en la consola al ir al detalle de pedidos
    window.onclick = (event) => { if (event.target == modal) modal.style.display = 'none'; };

    guardarBtn.addEventListener('click', function() {
        const comentario = document.getElementById('textoResena').value.trim();
        if (!comentario) {
            alert('Escribe un comentario');
            return;
        }
        guardarBtn.disabled = true;
        fetch('ajax_comentar.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `producto_id=${encodeURIComponent(currentProducto)}&pedido_id=${currentPedido}&comentario=${encodeURIComponent(comentario)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Reseña guardada');
                modal.style.display = 'none';
                const btn = document.querySelector(`.comentar-btn[data-producto="${currentProducto}"][data-pedido="${currentPedido}"]`);
                if (btn) {
                    const td = btn.parentElement;
                    td.innerHTML = `<button class="ver-resena" data-resena="${comentario.replace(/"/g, '&quot;')}">💬 Ver reseña</button>`;
                    td.querySelector('.ver-resena').addEventListener('click', function() {
                        alert(this.dataset.resena);
                    });
                }
            } else {
                alert(data.error || 'Error al guardar reseña');
            }
        })
        .catch(error => console.error('Error:', error))
        .finally(() => guardarBtn.disabled = false);
    });

    document.querySelectorAll('.ver-resena').forEach(btn => {
        btn.addEventListener('click', function() {
            alert(this.dataset.resena);
        });
    });
});