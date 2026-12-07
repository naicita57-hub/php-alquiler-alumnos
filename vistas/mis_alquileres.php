<?php
$idUsuario  = $_SESSION['loggedIn']['id'] ?? 0;
$alquileres = Alquiler::get_x_usuario($idUsuario);
?>

<div class="py-10 max-w-5xl mx-auto px-4 space-y-8">

    <div class="border-b border-slate-200 pb-5 flex flex-wrap justify-between items-end gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-black text-slate-800">Mis Alquileres</h2>
            <p class="text-slate-500 text-sm mt-1">Revisá el estado de tus reservas y el historial de tus equipos.</p>
        </div>
        <a href="index.php?p=productos" class="inline-flex items-center gap-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold px-4 py-2 rounded-xl text-xs transition-colors">
            + Nuevo Alquiler
        </a>
    </div>

    <?php if (empty($alquileres)): ?>
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-md mx-auto space-y-4 shadow-sm">
            <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002-2h2a2 2 0 002 2" />
                </svg>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Todavia no realizaste alquileres</h3>
                <p class="text-slate-400 text-xs mt-1">Explorá nuestro catálogo de insumos para encontrar lo que necesitás.</p>
            </div>
            <a href="index.php?p=productos" class="inline-block bg-pink-600 hover:bg-pink-700 text-white font-bold px-6 py-2.5 rounded-full text-xs shadow-md transition-colors">
                Ir al Catálogo
            </a>
        </div>

    <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($alquileres as $alquiler): ?>
                <?php
                $items = Alquiler::get_detalle($alquiler->getId());
                $atrasado = $alquiler->estaAtrasado();
                ?>

                <article class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-all">

                    <div class="bg-slate-50/80 px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">

                        <div class="flex flex-wrap gap-4 text-sm text-slate-500 font-medium">
                            <div>
                                <span class="text-slate-400">Retiro:</span>
                                <strong class="text-slate-700"><?= date('d/m/Y', strtotime($alquiler->getFechaRetiro())); ?></strong>
                            </div>
                            <div>
                                <span class="text-slate-400">Devolución:</span>
                                <strong class="text-slate-700"><?= date('d/m/Y', strtotime($alquiler->getFechaDevolucion())); ?></strong>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="text-xs font-bold text-slate-400">#<?= $alquiler->getId(); ?></span>


                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?= $alquiler->getEstadoColor(); ?>">
                                <?= $alquiler->getEstadoTexto(); ?>
                            </span>

                            <?php if ($atrasado): ?>
                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700 animate-pulse">
                                    Devolución Atrasada
                                </span>
                            <?php endif; ?>
                        </div>

                    </div>

                    <div class="p-6 space-y-4">
                        <div class="divide-y divide-slate-100">
                            <?php foreach ($items as $item): ?>
                                <div class="py-3 first:pt-0 last:pb-0 flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <img src="assets/imagenes/<?= htmlspecialchars($item['imagen']); ?>" alt="<?= htmlspecialchars($item['nombre']); ?>" class="w-12 h-12 object-contain bg-slate-50 border border-slate-100 rounded-xl p-1">
                                        <div>
                                            <h4 class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($item['nombre']); ?></h4>
                                            <p class="text-xs text-slate-400">Cantidad: <strong><?= (int)$item['cantidad']; ?></strong></p>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-indigo-600">
                                        $<?= number_format($item['precio'], 0, ',', '.'); ?>/día
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-semibold text-slate-400">
                                Pedido el <?= date('d/m/Y', strtotime($alquiler->getFechaPedido())); ?>
                            </span>
                            <div class="text-right">
                                <span class="text-xs text-slate-400 block">Total del alquiler</span>
                                <span class="text-lg font-black text-slate-900">$<?= number_format($alquiler->getMontoTotal(), 0, ',', '.'); ?></span>
                            </div>
                        </div>
                    </div>

                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>