// js/admin_pedido_detalle.js
document.addEventListener('DOMContentLoaded', function() {
    const btn = document.getElementById('btn_cambiar_estado');
    if (!btn) return;

    btn.addEventListener('click', function() {
        const selector = document.getElementById('selector_estado');
        const nuevo = selector.value;
        const idPedido = selector.dataset.idPedido;
        const msgDiv = document.getElementById('mensaje_estado');

        if (!idPedido) {
            msgDiv.innerHTML = '<span style="color:red;">Error: ID de pedido no encontrado</span>';
            return;
        }

        btn.disabled = true;
        msgDiv.style.display = 'block';
        msgDiv.innerHTML = 'Actualizando...';

        fetch('../ajax_actualizar_estatus.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `id_pedido=${encodeURIComponent(idPedido)}&estatus=${encodeURIComponent(nuevo)}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                msgDiv.innerHTML = '<span style="color:green;">Estado actualizado correctamente.</span>';
                document.getElementById('estado_actual').innerText = nuevo;
                selector.value = nuevo;
                setTimeout(() => location.reload(), 1000);
            } else {
                msgDiv.innerHTML = '<span style="color:red;">Error: ' + data.error + '</span>';
                btn.disabled = false;
            }
        })
        .catch(error => {
            console.error('Fetch error:', error);
            msgDiv.innerHTML = '<span style="color:red;">Error de conexión: ' + error.message + '</span>';
            btn.disabled = false;
        });
    });
});