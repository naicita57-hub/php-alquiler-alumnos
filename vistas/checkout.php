<?php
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

   
    <div class="mb-8 border-b border-slate-200/80 pb-6">
        <h2 class="text-3xl font-bold tracking-tight text-slate-900">Confirmación de Alquiler</h2>
        <p class="text-slate-500 text-sm mt-1">Ajustá las fechas de retiro y devolución específicas de ser necesario</p>
    </div>

    <form action="actions/checkout_acc.php" method="POST" class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        
        <!-- equipos con su respectivas fechasss -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-sm space-y-8">
            
            <!-- Solicitante -->
            <div class="space-y-3">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">1. Solicitante</h3>
                <div class="bg-slate-50/70 border border-slate-100 rounded-xl p-4 flex justify-between items-center gap-2">
                    <div>
                        <span class="text-xs text-slate-400 block">Alumno / Docente</span>
                        <strong class="text-slate-800 text-sm font-semibold"><?= htmlspecialchars($usuario['nombre'] . ' ' . $usuario['apellido']); ?></strong>
                    </div>
                    <span class="text-xs text-slate-500 font-medium bg-white px-3 py-1 rounded-lg border border-slate-200/60">
                        <?= htmlspecialchars($usuario['email']); ?>
                    </span>
                </div>
            </div>

            <!-- equipos por item -->
            <article class="space-y-4 pt-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">2. Fechas por Equipo</h3>
                
                <div class="space-y-6 divide-y divide-slate-100">
                    <?php foreach ($lineas as $idProd => $l): $p = $l['producto']; ?>
                        <?php 
                            $fRetiro = $l['fecha_retiro'] ?? date('Y-m-d');
                            $fDevol  = $l['fecha_devolucion'] ?? date('Y-m-d', strtotime('+1 day'));
                        ?>
                        <div class="pt-4 first:pt-0 space-y-3">
                            
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <img src="assets/imagenes/<?= htmlspecialchars($p->getImagen()); ?>" alt="<?= htmlspecialchars($p->getNombre()); ?>" class="w-12 h-12 object-contain bg-slate-50 border border-slate-200/60 rounded-xl p-1.5">
                                    <div>
                                        <h4 class="font-semibold text-slate-800 text-sm"><?= htmlspecialchars($p->getNombre()); ?></h4>
                                        <p class="text-xs text-slate-400">
                                            Cantidad: <strong class="text-slate-700"><?= (int)$l['cantidad']; ?></strong> | 
                                            $<?= number_format($p->getPrecio(), 0, ',', '.'); ?> / día
                                        </p>
                                    </div>
                                </div>

                               
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-semibold text-slate-700" id="subtotal_<?= $idProd; ?>">
                                        --
                                    </span>
                                    <button
                                        type="submit"
                                        formaction="actions/remove_item_acc.php?return_to=checkout"
                                        formmethod="POST"
                                        formnovalidate
                                        name="id_producto"
                                        value="<?= $p->getId(); ?>"
                                        class="text-xs font-semibold text-rose-600 hover:text-rose-700"
                                        aria-label="Quitar <?= htmlspecialchars($p->getNombre()); ?> del pedido"
                                    >
                                        Quitar
                                    </button>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 bg-slate-50/80 p-3.5 rounded-xl border border-slate-200/60">
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-600 mb-1">Fecha Retiro</label>
                                    <input 
                                        type="date" 
                                        name="fechas[<?= $p->getId(); ?>][retiro]" 
                                        value="<?= htmlspecialchars($fRetiro); ?>"
                                        min="<?= date('Y-m-d'); ?>"
                                        required
                                        class="input-fecha-retiro w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 font-medium outline-none focus:border-slate-800"
                                        data-id="<?= $idProd; ?>"
                                        data-precio="<?= (float)$p->getPrecio(); ?>"
                                        data-cantidad="<?= (int)$l['cantidad']; ?>"
                                    >
                                </div>
                                <div>
                                    <label class="block text-[11px] font-medium text-slate-600 mb-1">Fecha Devolución</label>
                                    <input 
                                        type="date" 
                                        name="fechas[<?= $p->getId(); ?>][devolucion]" 
                                        value="<?= htmlspecialchars($fDevol); ?>"
                                        min="<?= date('Y-m-d', strtotime('+1 day')); ?>"
                                        required
                                        class="input-fecha-devolucion w-full bg-white border border-slate-300 rounded-lg px-2.5 py-1.5 text-xs text-slate-800 font-medium outline-none focus:border-slate-800"
                                        data-id="<?= $idProd; ?>"
                                        data-precio="<?= (float)$p->getPrecio(); ?>"
                                        data-cantidad="<?= (int)$l['cantidad']; ?>"
                                    >
                                </div>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </article>

        </div>

        <!-- resumen -->
        <div class="lg:col-span-5">
            <div class="bg-slate-50/80 border border-slate-200/90 rounded-2xl p-7 space-y-6 sticky top-24">
                
                <div class="border-b border-slate-200/80 pb-3">
                    <h3 class="text-base font-bold text-slate-900">Resumen del Pedido</h3>
                    <span class="text-xs text-slate-400">Total acumulado de todos los equipos</span>
                </div>

                <div class="space-y-3 text-xs">
                    <div class="flex justify-between items-center text-slate-600">
                        <span>Equipos a alquilar:</span>
                        <strong class="text-slate-800 font-semibold"><?= count($lineas); ?></strong>
                    </div>

                    <div class="border-t border-slate-200/80 pt-4 flex justify-between items-baseline">
                        <span class="text-slate-900 font-bold text-sm">Total Estimado</span>
                        <span id="montoTotalCheckout" class="text-3xl font-extrabold text-slate-900">$0</span>
                    </div>
                </div>

                <button 
                    type="submit"
                    id="btnConfirmarAlquiler"
                    class="w-full bg-pink-600 hover:bg-pink-700 active:bg-pink-800 text-white font-semibold py-3.5 px-6 rounded-xl text-sm transition-all shadow-sm cursor-pointer"
                >
                    Confirmar Alquiler
                </button>

                <a href="index.php?p=productos" class="block text-center text-xs font-medium text-slate-400 hover:text-slate-700 transition-colors">
                    <i class="fa-solid fa-arrow-left text-sm" aria-hidden="true"></i> Volver al catálogo
                </a>

            </div>
        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const btnSubmit = document.getElementById('btnConfirmarAlquiler');

    function recalcularTodo() {
        let totalGeneral = 0;
        let hayError     = false;

        const inputsRetiro = document.querySelectorAll('.input-fecha-retiro');

        inputsRetiro.forEach(inputR => {
            const id       = inputR.dataset.id;
            const precio   = parseFloat(inputR.dataset.precio);
            const cantidad = parseInt(inputR.dataset.cantidad);
            const inputD   = document.querySelector(`.input-fecha-devolucion[data-id="${id}"]`);
            const elemSub  = document.getElementById(`subtotal_${id}`);

            if (!inputD) return;

            // limpiar 
            inputR.classList.remove('border-rose-500', 'ring-1', 'ring-rose-500');
            inputD.classList.remove('border-rose-500', 'ring-1', 'ring-rose-500');

            const f1  = new Date(inputR.value + 'T00:00:00');
            const f2  = new Date(inputD.value + 'T00:00:00');
            const hoy = new Date();
            hoy.setHours(0, 0, 0, 0);


            // antes al dia de hoy
            if (f1 < hoy) {
                hayError = true;
                inputR.classList.add('border-rose-500', 'ring-1', 'ring-rose-500');
                if (elemSub) {
                    elemSub.innerHTML = `<span class="text-rose-600 font-bold text-xs"> El retiro no puede ser antes de hoy </span>`;
                }
                return;
            }

            // fecha devolucion no puede ser igual o anterior q la de retiro 
            if (f2 <= f1) {
                 hayError = true;
            inputD.classList.add('border-rose-500', 'ring-1', 'ring-rose-500');
                if (elemSub) {
                    const esMismoDia = f2.getTime() === f1.getTime();
                    elemSub.innerHTML = esMismoDia
                        ? `<span class="text-rose-600 font-bold text-xs">La devolución debe ser por lo menos un día después del retiro</span>`
                        : `<span class="text-rose-600 font-bold text-xs">La devolución no puede ser anterior al retiro</span>`;
                }
                return;
}

            // calculo de los dias
            const diffTime = Math.abs(f2 - f1);
            const dias     = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;

            // si excede 15 dias 
            if (dias > 15) {
                hayError = true;
                inputD.classList.add('border-rose-500', 'ring-1', 'ring-rose-500');
                if (elemSub) {
                    elemSub.innerHTML = `<span class="text-rose-600 font-bold text-xs"><i class="fa-solid fa-triangle-exclamation" aria-hidden="true"></i> Máximo 15 días (${dias} d)</span>`;
                }
                return;
            }

            // si todo okay 
            const subtotal = precio * cantidad * dias;
            totalGeneral += subtotal;

            if (elemSub) {
                elemSub.innerHTML = `<span class="text-slate-700 font-semibold">$${subtotal.toLocaleString('es-AR')} (${dias} d)</span>`;
            }
        });

        // 2. Actualizamos el total general acumulado
        const elemTotal = document.getElementById('montoTotalCheckout');
        if (elemTotal) {
            elemTotal.textContent = `$${totalGeneral.toLocaleString('es-AR')}`;
        }

        // 3. Habilitamos o deshabilitamos el botón de confirmación
        if (btnSubmit) {
            if (hayError) {
                btnSubmit.disabled = true;
                btnSubmit.classList.add('opacity-50', 'cursor-not-allowed');
            } else {
                btnSubmit.disabled = false;
                btnSubmit.classList.remove('opacity-50', 'cursor-not-allowed');
            }
        }
    }

    // Escuchamos cambios en cualquier input de fecha
    document.querySelectorAll('.input-fecha-retiro, .input-fecha-devolucion').forEach(inp => {
        inp.addEventListener('change', recalcularTodo);
    });

    // Ejecución inicial al cargar la pantalla
    recalcularTodo();
});
</script>