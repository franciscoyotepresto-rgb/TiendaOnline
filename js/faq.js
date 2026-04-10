// js/faq.js - Maneja la visualización de preguntas frecuentes
document.addEventListener('DOMContentLoaded', function() {
    var faqLink = document.getElementById('faq-link');
    if (faqLink) {
        faqLink.addEventListener('click', function(e) {
            e.preventDefault();
            var container = document.getElementById('faq-container');
            if (!container) return;

            if (container.style.display === 'none' || container.style.display === '') {
                // Si está vacío, cargar contenido
                if (container.innerHTML.trim() === '') {
                    fetch('faq.txt')
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('No se pudo cargar el archivo.');
                            }
                            return response.text();
                        })
                        .then(data => {
                            // Convertir saltos de línea a <br> para mantener formato
                            container.innerHTML = data.replace(/\n/g, '<br>');
                        })
                        .catch(error => {
                            container.innerHTML = 'Error al cargar las preguntas frecuentes.';
                        });
                }
                container.style.display = 'block';
            } else {
                container.style.display = 'none';
            }
        });
    }
});