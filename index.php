<?php include 'header.php'; ?>

<div class="relative overflow-hidden rounded-3xl bg-slate-900 py-16 px-8 md:px-16 shadow-2xl mb-16">
    <div class="absolute inset-0 opacity-20 pointer-events-none">
        </div>
    <div class="relative z-10 max-w-3xl">
        <h1 class="text-4xl md:text-6xl font-black text-white leading-tight mb-6">
            Todo el Acero y Materiales <br>
            <span class="text-blue-500">para tu obra en Monterrey</span>
        </h1>
        <p class="text-lg text-slate-300 mb-10 max-w-xl">
            Suministramos materiales de alta calidad para proyectos residenciales e industriales. Realiza tu pedido en línea de forma segura y rápida.
        </p>
        <div class="flex flex-wrap gap-4">
            <a href="productos.php" class="bg-blue-600 hover:bg-blue-700 text-white font-black py-4 px-8 rounded-xl transition-all transform hover:scale-105 shadow-lg">
                VER CATÁLOGO COMPLETO
            </a>
            <button id="faq-link" class="bg-slate-800 hover:bg-slate-700 text-white font-bold py-4 px-8 rounded-xl transition-all border border-slate-700">
                Preguntas Frecuentes
            </button>
        </div>
    </div>
</div>

<div id="faq-container" style="display:none;" class="mb-16 p-8 bg-white border-2 border-blue-50 rounded-2xl shadow-sm">
    <div class="flex items-center justify-between mb-4">
        <h3 class="text-xl font-bold text-gray-800">Centro de Ayuda</h3>
        <button onclick="document.getElementById('faq-container').style.display='none'" class="text-gray-400 hover:text-gray-600">✕ Cerrar</button>
    </div>
    <div id="faq-content" class="prose prose-blue max-w-none text-gray-600">
        </div>
</div>

<?php include 'footer.php'; ?>

<script src="js/faq.js"></script>