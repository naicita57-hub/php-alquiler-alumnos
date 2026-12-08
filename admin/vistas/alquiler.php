<?php
$activos    = Alquiler::activos();
$anteriores = Alquiler::anteriores();
$productos  = Alquiler::estado_productos();
?>

<section class="py-8 space-y-8">

    <div class="border-b border-slate-200 pb-5 flex flex-wrap justify-between items-end gap-4">
        <div>
            <h2 class="text-2xl md:text-3xl font-black text-slate-800">Administración de Alquileres</h2>
            <p class="text-slate-500 text-sm mt-1">Retiros, devoluciones y estado de cada pedido.</p>
        </div>
        <span class="bg-indigo-100 text-indigo-700 font-bold px-4 py-2 rounded-xl text-sm">
            En curso: <?= count($activos); ?>
        </span>
    </div>

    <?php foreach (['Alquileres activos' => $activos, 'Alquileres archivados' => $anteriores] as $titulo => $lista): ?>

        <h3 class="text-lg font-bold text-slate-700">
            <?= $titulo; ?>
            <span class="text-sm font-semibold text-slate-400">(<?= count($lista); ?>)</span>
        </h3>

        <?php if (empty($lista)): ?>
            <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center text-slate-400 shadow-sm">
                No hay alquileres en esta sección.
            </div>
        <?php else: ?>
            <div class="space-y-6">
                <?php foreach ($lista as $a): ?>
                    <?php $items = Alquiler::get_detalle($a->getId()); ?>

                    <article class="bg-white/90 backdrop-blur-md rounded-3xl border border-slate-200 shadow-sm overflow-hidden hover:shadow-md transition-all">

                        <!-- Cabecera: alumno, fechas y estado -->
                        <div class="bg-slate-50/80 px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                            <div class="flex flex-wrap gap-x-6 gap-y-1 text-sm text-slate-500 font-medium">
                                <div>
                                    <span class="text-slate-400">Alumno:</span>
                                    <strong class="text-slate-700"><?= htmlspecialchars($a->getNombreUsuario()); ?></strong>
                                </div>
                                <div>
                                    <span class="text-slate-400">Retiro:</span>
                                    <strong class="text-slate-700"><?= date('d/m/Y', strtotime($a->getFechaRetiro())); ?></strong>
                                </div>
                                <div>
                                    <span class="text-slate-400">Devolución:</span>
                                    <strong class="text-slate-700"><?= date('d/m/Y', strtotime($a->getFechaDevolucion())); ?></strong>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <span class="text-xs font-bold text-slate-400">#<?= $a->getId(); ?></span>

                                <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?= $a->getEstadoColor(); ?>">
                                    <?= $a->getEstadoTexto(); ?>
                                </span>

                                <?php if ($a->estaAtrasado()): ?>
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700 animate-pulse">
                                        Atrasado <?= $a->diasAtraso(); ?> <?= $a->diasAtraso() === 1 ? 'día' : 'días'; ?>
                                    </span>
                                <?php elseif ($a->getEstado() === Alquiler::DEVUELTO && $a->getFechaDevolucionReal()): ?>
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold <?= $a->diasAtraso() > 0 ? 'bg-amber-100 text-amber-700' : 'bg-emerald-50 text-emerald-700'; ?>">
                                        Devuelto el <?= date('d/m/Y', strtotime($a->getFechaDevolucionReal())); ?>
                                        <?= $a->diasAtraso() > 0 ? '· ' . $a->diasAtraso() . ' d de atraso' : '· a tiempo'; ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>

                        <!-- Productos del alquiler -->
                        <div class="p-6 space-y-4">
                            <div class="divide-y divide-slate-100">
                                <?php foreach ($items as $item): ?>
                                    <div class="py-3 first:pt-0 last:pb-0 flex flex-wrap items-center justify-between gap-4">
                                        <div class="flex items-center gap-3">
                                            <img src="../assets/imagenes/<?= htmlspecialchars($item['imagen']); ?>"
                                                alt="<?= htmlspecialchars($item['nombre']); ?>"
                                                class="w-12 h-12 object-contain bg-slate-50 border border-slate-100 rounded-xl p-1">
                                            <div>
                                                <h4 class="font-bold text-slate-800 text-sm"><?= htmlspecialchars($item['nombre']); ?></h4>
                                                <p class="text-xs text-slate-400">
                                                    Cantidad: <strong><?= (int) $item['cantidad']; ?></strong> ·
                                                    <?= date('d/m', strtotime($item['fecha_retiro'])); ?> → <?= date('d/m', strtotime($item['fecha_devolucion'])); ?> ·
                                                    $<?= number_format($item['precio'], 0, ',', '.'); ?>/día
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-center gap-2">
                                            <?php if ($item['fecha_devolucion_real'] !== null): ?>
                                                <span class="text-xs font-semibold text-emerald-600">
                                                    ✓ Devuelto <?= date('d/m', strtotime($item['fecha_devolucion_real'])); ?>
                                                </span>
                                            <?php elseif ($a->getEstado() === Alquiler::EN_USO): ?>
                                                <?php if ($item['fecha_devolucion'] < date('Y-m-d')): ?>
                                                    <span class="text-xs font-semibold text-rose-600">Vencido</span>
                                                <?php endif; ?>
                                                <form action="actions/devolver_detalle_acc.php" method="post" class="inline">
                                                    <input type="hidden" name="id_detalle" value="<?= (int) $item['id']; ?>">
                                                    <button type="submit" class="text-xs font-bold px-3 py-1 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white cursor-pointer">
                                                        Devolver
                                                    </button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>

                            <!-- Pie: fecha de pedido, acciones y total -->
                            <div class="pt-4 border-t border-slate-100 flex flex-wrap items-center justify-between gap-4">
                                <span class="text-xs font-semibold text-slate-400">
                                    Reservado el <?= date('d/m/Y H:i', strtotime($a->getFechaPedido())); ?>
                                </span>

                                <div class="flex flex-wrap items-center gap-2">
                                    <?php foreach ($a->transiciones_posibles() as $nuevo):
                                        $esCancelar = ($nuevo === Alquiler::CANCELADO);
                                    ?>
                                        <form action="actions/editar_estado_acc.php" method="post" class="inline"
                                            <?= $esCancelar ? 'onsubmit="return confirm(\'¿Cancelar este alquiler?\');"' : ''; ?>>
                                            <input type="hidden" name="id" value="<?= $a->getId(); ?>">
                                            <input type="hidden" name="estado" value="<?= $nuevo; ?>">
                                            <button type="submit"
                                                class="text-xs font-bold px-3 py-1.5 rounded-lg text-white cursor-pointer
                                                <?= $esCancelar ? 'bg-rose-500 hover:bg-rose-600' : 'bg-indigo-600 hover:bg-indigo-700'; ?>">
                                                <?= Alquiler::ACCIONES[$nuevo]; ?>
                                            </button>
                                        </form>
                                    <?php endforeach; ?>

                                    <?php if ($a->getEstado() === Alquiler::DEVUELTO && $titulo === 'Alquileres activos'): ?>
                                        <form action="actions/archivar_alquiler_acc.php" method="post" class="inline">
                                            <input type="hidden" name="id" value="<?= $a->getId(); ?>">
                                            <button type="submit" class="text-xs font-bold px-3 py-1.5 rounded-lg bg-slate-200 hover:bg-slate-300 text-slate-700 cursor-pointer">
                                                Archivar
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>

                                <div class="text-right">
                                    <span class="text-xs text-slate-400 block">Importe</span>
                                    <span class="text-lg font-black text-slate-900">$<?= number_format($a->getMontoTotal(), 0, ',', '.'); ?></span>
                                </div>
                            </div>
                        </div>
                    </article>

                <?php endforeach; ?>
            </div>
        <?php endif; ?>

    <?php endforeach; ?>