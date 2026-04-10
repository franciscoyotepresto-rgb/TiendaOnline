document.addEventListener('DOMContentLoaded', function() {
    const selectDir = document.getElementById('direccion_id');
    const usarExistente = document.getElementById('usar_existente');
    const manualDiv = document.getElementById('direccion_manual');
    if (!manualDiv) return;

    const manualInputs = manualDiv.querySelectorAll('input, select, textarea');

    function toggleManual() {
        const useExisting = usarExistente && usarExistente.checked && selectDir && selectDir.value !== '';
        if (useExisting) {
            manualDiv.style.display = 'none';
            // Quitar required de los campos manuales
            manualInputs.forEach(input => {
                input.removeAttribute('required');
            });
        } else {
            manualDiv.style.display = 'block';
            // Restaurar required
            manualInputs.forEach(input => {
                input.setAttribute('required', 'required');
            });
        }
    }

    if (selectDir && usarExistente) {
        selectDir.addEventListener('change', toggleManual);
        usarExistente.addEventListener('change', toggleManual);
        toggleManual(); // estado inicial
    }

    // Respaldo: al enviar el formulario, si los campos están ocultos, quitar required temporalmente
    const form = document.getElementById('checkoutForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            if (manualDiv.style.display === 'none') {
                // Quitar required de los campos ocultos antes de enviar
                manualInputs.forEach(input => {
                    input.removeAttribute('required');
                });
            }
        });
    }

    console.log('checkout.js cargado correctamente');
});
