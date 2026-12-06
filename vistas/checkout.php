<?php
// 1. Verificación de sesión e insumos en el carrito
Autenticacion::verify();

$lineas   = Carrito::detalle();
$totalDia = Carrito::total_x_dia();

if (empty($lineas)) {
    Alerta::add_alerta('warning', 'Tu carrito está vacío.');
    header('Location: index.php?p=productos');
    exit;
}

$usuario = $_SESSION['loggedIn'];
?>

<div class="py-12 max-w-5xl mx-auto px-4 sm:px-6">

    <div class="mb-10 border-b border-slate-200/80 pb-6">
        <h2 class="text-3xl font-bold tracking-tight text-slate-900">Confirmación de alquiler</h2>
        <p class="text-slate-500 text-sm mt-1 font-normal">Revisá el detalle de tu solicitud y confirmá las fechas de retiro y devolución.</p>
    </div>

    <form action="actions/checkout_acc.php" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-8 shadow-sm space-y-8">
            
          
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">1. Solicitante</h3>
                <div class="bg-slate-50/70 border border-slate-100 rounded-xl p-4 flex flex-wrap justify-between items-center gap-2">
                    <div>
                        <span class="text-xs text-slate-400 block font-normal">Alumno </span>
                        <strong class="text-slate-800 text-sm font-semibold"><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?></strong>
                    </div>
                    <span class="text-xs text-slate-500 font-medium bg-white px-3 py-1 rounded-lg border border-slate-200/60">
                        <?= htmlspecialchars($usuario['email']); ?>
                    </span>
                </div>
            </div>

            <!-- fechas -->
            <div class="space-y-4 pt-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">2. Período de reserva</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="fecha_retiro" class="block text-xs font-medium text-slate-700 mb-1.5">Fecha de Retiro *</label>
                        <input 
                            type="date" 
                            id="fecha_retiro"
                            name="fecha_retiro" 
                            min="<?= date('Y-m-d'); ?>"
                            value="<?= date('Y-m-d'); ?>"
                            required 
                            class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:border-slate-800 focus:ring-1 focus:ring-slate-800 transition-all font-medium"
                        >
                    </div>
                    <div>
                        <label for="fecha_devolucion" class="block text-xs font-medium text-slate-700 mb-1.5">Fecha de Devolución *</label>
                        <input 
                            type="date" 
                            id="fecha_devolucion"
                            name="fecha_devolucion" 
                            min="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                            value="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                            required 
                            class="w-full bg-white border border-slate-300 rounded-xl px-3.5 py-2.5 text-sm text-slate-800 outline-none focus:border-slate-800 focus:ring-1 focus:ring-slate-800 transition-all font-medium"
                        >
                    </div>
                </div>
                <p class="text-[12px] text-slate-400 font-normal">
                    * El retiro y devolución se realiza en el departamento de alumnos.
                </p>
            </div>

            <!-- resumen equipos -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">3. Equipos Seleccionados</h3>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($lineas as $l): $p = $l['producto']; ?>
                        <div class="py-3.5 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                            <div class="flex items-center gap-4">
                                <img src="assets/imagenes/<?= htmlspecialchars($p->getImagen()); ?>" alt="<?= htmlspecialchars($p->getNombre()); ?>" class="w-12 h-12 object-contain bg-slate-50 border border-slate-200/60 rounded-xl p-1.5">
                                <div>
                                    <h4 class="font-semibold text-slate-800 text-sm"><?= htmlspecialchars($p->getNombre()); ?></h4>
                                    <p class="text-xs text-slate-400 font-normal">Cantidad: <strong class="text-slate-600 font-medium"><?= (int)$l['cantidad']; ?></strong></p>
                                </div>
                            </div>
                            <span class="text-xs font-semibold text-slate-600">
                                $<?= number_format($l['subtotal_dia'], 0, ',', '.'); ?> <span class="text-[10px] text-slate-400 font-normal">/día</span>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

        </div>

        <!-- resumen para pago? -->
        <div class="lg:col-span-5">
            <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-7 space-y-7 sticky top-24">
                
                <div class="border-b border-slate-200/80 pb-4">
                    <h3 class="text-base font-bold text-slate-900 tracking-tight">Resumen de la reserva</h3>
                    <span class="text-xs text-slate-400 font-normal">Total según cantidad de días</span>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="flex justify-between items-center text-slate-600">
                        <span class="font-normal">Tarifa diaria total:</span>
                        <span class="font-semibold text-slate-800">$<?= number_format($totalDia, 0, ',', '.'); ?></span>
                    </div>

                    <div class="flex justify-between items-center text-slate-600">
                        <span class="font-normal">Duración del alquiler:</span>
                        <span id="diasCalculados" class="font-semibold text-slate-800">1 día</span>
                    </div>

                    <div class="border-t border-slate-200/80 pt-4 flex justify-between items-baseline">
                        <div>
                            <span class="text-slate-900 font-bold text-sm block">Total estimado</span>
                        </div>
                        <span id="montoTotal" class="text-3xl font-extrabold text-slate-900 tracking-tight">
                            $<?= number_format($totalDia, 0, ',', '.'); ?>
                        </span>
                    </div>
                </div>
                <div class="space-y-3 pt-2">
                    <button 
                        type="submit" 
                        class="w-full bg-pink-600 hover:bg-pink-700 active:bg-pink-800 text-white font-semibold py-3.5 px-6 rounded-xl text-sm transition-all shadow-sm cursor-pointer text-center block"
                    >
                        Confirmar Alquiler
                    </button>

                    <a href="index.php?p=productos" class="block text-center text-xs font-medium text-slate-400 hover:text-slate-700 transition-colors py-1">
                        ← Volver al catálogo
                    </a>
                </div>

            </div>
        </div>

    </form>

</div>

<!-- Script para calcular total dinámico según las fechas seleccionadas -->
<script>
document.addEventListener('DOMContentLoaded', () => {
    const inputRetiro = document.getElementById('fecha_retiro');
    const inputDevolucion = document.getElementById('fecha_devolucion');
    const txtDias = document.getElementById('diasCalculados');
    const txtTotal = document.getElementById('montoTotal');
    const precioXDia = <?= (float)$totalDia; ?>;

    function recalcular() {
        const f1 = new Date(inputRetiro.value);
        const f2 = new Date(inputDevolucion.value);

        if (f1 && f2 && f2 > f1) {
            const diffTime = Math.abs(f2 - f1);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            txtDias.textContent = diffDays + (diffDays === 1 ? ' día' : ' días');
            const total = diffDays * precioXDia;
            txtTotal.textContent = '$' + total.toLocaleString('es-AR');
        } else {
            txtDias.textContent = '1 día';
            txtTotal.textContent = '$' + precioXDia.toLocaleString('es-AR');
        }
    }

    inputRetiro?.addEventListener('change', recalcular);
    inputDevolucion?.addEventListener('change', recalcular);
});
</script>