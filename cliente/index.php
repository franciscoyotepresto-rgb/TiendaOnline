<?php 
require_once '../config.php';
requireCliente();
include 'header_cliente.php'; 
?>

<div class="max-w-4xl mx-auto">
    <div class="mb-12">
        <span class="text-blue-600 font-black uppercase tracking-widest text-xs">Panel de Control</span>
        <h2 class="text-4xl font-black text-slate-800 mt-2">Bienvenido de nuevo, <?php echo $_SESSION['user_nombre']; ?></h2>
        <p class="text-slate-500 mt-2 text-lg">Desde aquí puedes gestionar tu información personal y rastrear tus compras de materiales.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <a href="perfil.php" class="group bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all duration-300">
            <div class="bg-blue-50 w-14 h-14 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-blue-600 transition-colors duration-300">
                <svg class="w-7 h-7 text-blue-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Mi Perfil</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Actualiza tus datos de contacto, dirección de entrega y contraseña de acceso.</p>
            <div class="mt-6 flex items-center text-blue-600 font-bold text-sm">
                Gestionar perfil
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </div>
        </a>

        <a href="pedidos.php" class="group bg-white p-8 rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl hover:border-blue-100 transition-all duration-300">
            <div class="bg-slate-50 w-14 h-14 rounded-2xl flex items-center justify-center mb-6 group-hover:bg-slate-800 transition-colors duration-300">
                <svg class="w-7 h-7 text-slate-600 group-hover:text-white transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-slate-800 mb-2">Mis Pedidos</h3>
            <p class="text-slate-500 text-sm leading-relaxed">Consulta el historial de tus compras, estados de envío y descarga tus comprobantes.</p>
            <div class="mt-6 flex items-center text-slate-800 font-bold text-sm">
                Ver historial
                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </div>
        </a>
    </div>

    <div class="mt-12 bg-blue-50 rounded-2xl p-6 border border-blue-100 flex items-start gap-4">
        <div class="text-blue-600">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-blue-800 text-sm font-medium">
            ¿Necesitas ayuda con un pedido reciente? Recuerda que puedes contactar a soporte técnico o visitar nuestra tienda física en Salinas Victoria.
        </p>
    </div>
</div>

<?php include 'footer_cliente.php'; ?>