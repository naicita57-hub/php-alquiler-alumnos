<?php
$idUsuario  = $_SESSION['loggedIn']['id'] ?? 0;
$alquileres = Alquiler::get_x_usuario($idUsuario);
$estadosHistorial = [Alquiler::DEVUELTO, Alquiler::CANCELADO];
$alquileresActivos = array_filter(
    $alquileres,
    fn($alquiler) => !in_array($alquiler->getEstado(), $estadosHistorial, true)
);
$historialAlquileres = array_filter(
    $alquileres,
    fn($alquiler) => in_array($alquiler->getEstado(), $estadosHistorial, true)
);
?>

<div class="py-10 max-w-5xl mx-auto px-4 space-y-8">

    <div class="border-b border-slate-200 pb-5 flex flex-wrap justify-between items-end gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-black text-slate-800">Mis Alquileres</h2>
            <p class="text-slate-500 text-sm mt-1">Revisá el estado de tus reservas y el historial de tus equipos.</p>
        </div>
        <a href="index.php?p=productos" class="inline-flex items-center gap-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-600 font-bold px-4 py-2 rounded-xl text-xs transition-colors">
            <i class="fa-solid fa-plus" aria-hidden="true"></i> Nuevo Alquiler
        </a>
    </div>

    <?php if (empty($alquileres)): ?>
        <div class="bg-white rounded-3xl border border-slate-200 p-12 text-center max-w-md mx-auto space-y-4 shadow-sm">
            <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-full flex items-center justify-center mx-auto">
                 <i class="fa-solid fa-clipboard-list text-3xl" aria-hidden="true"></i>
            </div>
            <div>
                <h3 class="font-bold text-slate-800 text-lg">Todavía no tenés ningún alquiler activo</h3>
                <p class="text-slate-400 text-xs mt-1">Explorá nuestro catálogo de insumos para encontrar lo que necesitás.</p>
            </div>
            <a href="index.php?p=productos" class="inline-block bg-pink-600 hover:bg-pink-700 text-white font-bold px-6 py-2.5 rounded-full text-xs shadow-md transition-colors">
                Ir al Catálogo
            </a>
        </div>

    <?php else: ?>
        <?php foreach ([
            'Alquileres activos' => $alquileresActivos,
            'Historial de alquileres' => $historialAlquileres,
        ] as $titulo => $grupo): ?>
            <?php if ($titulo === 'Historial de alquileres' && empty($grupo)) continue; ?>
            <section class="space-y-4">
                <h3 class="text-lg font-bold text-slate-700">
                    <?= $titulo; ?>
                    <span class="text-sm font-semibold text-slate-400">(<?= count($grupo); ?>)</span>
                </h3>
                <?php if (empty($grupo)): ?>
                    <div class="bg-white rounded-2xl border border-slate-200 p-6 text-center text-slate-500 shadow-sm">
                        Todavía no tenés ningún alquiler activo.
                    </div>
                <?php else: ?>
                    <div class="space-y-6">
                <?php foreach ($grupo as $alquiler): ?>
                <?php
                $items = Alquiler::get_detalle($alquiler->getId());
                $atrasado = $alquiler->estaAtrasado();
                ?>

                <article class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-all">

                    <div class="bg-slate-50/80 px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">

                        <div class="flex flex-wrap gap-4 text-sm text-slate-500 font-medium">
                            <div>
                                <span class="text-slate-400">Pedido realizado:</span>
                                <strong class="text-slate-700"><?= date('d/m/Y H:i', strtotime($alquiler->getFechaPedido())); ?></strong>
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
                                <div class="py-3 first:pt-0 last:pb-0 flex flex-wrap items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <img src="assets/imagenes/<?= ($item['imagen']); ?>" alt="<?= ($item['nombre']); ?>" class="w-12 h-12 object-contain bg-slate-50 border border-slate-100 rounded-xl p-1">
                                        <div>
                                            <h4 class="font-bold text-slate-800 text-sm"><?= ($item['nombre']); ?></h4>
                                            <p class="text-xs text-slate-500 mt-1">Cantidad: <strong><?= (int)$item['cantidad']; ?></strong></p>
                                            <div class="mt-2 flex flex-wrap gap-2">
                                                <div class="inline-flex items-center gap-2 rounded-lg bg-sky-50 px-3 py-2">
                                                    <span class="text-[10px] font-bold uppercase tracking-wide text-sky-700">Retiro</span>
                                                    <span class="text-sm font-bold text-slate-800"><?= date('d/m/Y', strtotime($item['fecha_retiro'])); ?></span>
                                                </div>
                                                <div class="inline-flex items-center gap-2 rounded-lg bg-indigo-50 px-3 py-2">
                                                    <span class="text-[10px] font-bold uppercase tracking-wide text-indigo-700">Devolución</span>
                                                    <span class="text-sm font-bold text-slate-800"><?= date('d/m/Y', strtotime($item['fecha_devolucion'])); ?></span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <span class="text-sm font-semibold text-indigo-600">
                                        $<?= number_format($item['precio'], 0, ',', '.'); ?>/día
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        </div>

                        <div class="pt-4 border-t border-slate-100 flex justify-end">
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
            </section>
        <?php endforeach; ?>
    <?php endif; ?>

</div>