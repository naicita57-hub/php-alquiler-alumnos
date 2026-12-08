<?php
$alquileres = Alquiler::activos();
$anteriores = Alquiler::anteriores();
echo Alerta::get_alertas();
?>

<section class="py-8 space-y-8">

    <div class="p-6 bg-white rounded-3xl border border-slate-200 shadow-md">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <div>
                <h2 class="text-xl font-bold text-slate-800">Alquileres Activos</h2>
                <p class="text-sm text-slate-500">Incluye devoluciones pendientes de archivar.</p>
            </div>
            <span class="bg-indigo-100 text-indigo-700 font-bold px-4 py-2 rounded-xl text-sm">
                Total: <?= count($alquileres); ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="hidden lg:table-cell px-4 py-3">ID</th>
                        <th class="px-4 py-3">Alumno</th>
                        <th class="px-4 py-3">Equipos</th>
                        <th class="hidden md:table-cell px-4 py-3">Fechas</th>
                        <th class="hidden md:table-cell px-4 py-3">Importe</th>
                        <th class="px-4 py-3 text-right">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alquileres)): ?>
                        <tr>
                            <td colspan="6" class="p-4 text-center text-slate-400">No hay alquileres registrados.</td>
                        </tr>
                        <?php else: foreach ($alquileres as $a): ?>
                            <tr class="border-b border-slate-100 hover:bg-slate-50 transition-colors">
                                <td class="hidden lg:table-cell px-4 py-5 text-sm font-medium text-slate-400">#<?= $a->getId(); ?></td>
                                <td class="min-w-[8rem] px-4 py-5 font-semibold text-slate-800">
                                    <?= htmlspecialchars($a->getNombreUsuario(), ENT_QUOTES, 'UTF-8'); ?>
                                    <span class="block lg:hidden text-xs font-normal text-slate-400">#<?= $a->getId(); ?></span>
                                    <span class="block md:hidden text-xs font-normal text-slate-400">
                                        <?= date('d/m/Y', strtotime($a->getFechaRetiro())); ?> <i class="fa-solid fa-arrow-right mx-1" aria-hidden="true"></i> <?= date('d/m/Y', strtotime($a->getFechaDevolucion())); ?>
                                    </span>
                                </td>
                                <td class="px-4 py-5 text-sm text-slate-500">
                                    <div class="line-clamp-2 max-w-[14rem] leading-5 md:max-w-[20rem]">
                                        <?php foreach (Alquiler::get_detalle($a->getId()) as $d): ?>
                                            <?= (int) $d['cantidad']; ?> x <?= htmlspecialchars($d['nombre'], ENT_QUOTES, 'UTF-8'); ?><br>
                                        <?php endforeach; ?>
                                    </div>
                                </td>
                                <td class="hidden md:table-cell px-4 py-5 whitespace-nowrap text-sm text-slate-500">
                                    <?= $a->getFechaRetiro(); ?> <i class="fa-solid fa-arrow-right mx-1" aria-hidden="true"></i> <?= $a->getFechaDevolucion(); ?>
                                </td>
                                <td class="hidden md:table-cell px-4 py-5 whitespace-nowrap text-sm font-medium tabular-nums text-slate-600">
                                    $<?= number_format($a->getMontoTotal(), 0, ',', '.'); ?>
                                </td>
                                <td class="px-4 py-5 text-right">
                                    <form action="<?= $a->getEstado() === Alquiler::DEVUELTO ? 'actions/archivar_alquiler_acc.php' : 'actions/editar_estado_acc.php'; ?>" method="post">
                                        <input type="hidden" name="id" value="<?= $a->getId(); ?>">
                                        <label class="sr-only" for="estado-alquiler-<?= $a->getId(); ?>">Estado del alquiler <?= $a->getId(); ?></label>
                                        <div class="relative inline-flex">
                                            <select id="estado-alquiler-<?= $a->getId(); ?>" name="estado" required
                                                onchange="if (this.value === '<?= Alquiler::CANCELADO; ?>' && !confirm('¿Seguro que querés cancelar este alquiler?')) { this.selectedIndex = 0; return; } this.form.requestSubmit();"
                                                class="appearance-none cursor-pointer rounded-full border border-current/20 py-2 pl-4 pr-9 text-xs font-bold shadow-sm transition hover:shadow <?= $a->getEstadoColor(); ?>">
                                                <option value="" selected disabled><?= $a->getEstadoTexto(); ?></option>
                                                <?php foreach ($a->transiciones_posibles() as $nuevo): ?>
                                                    <option value="<?= $nuevo; ?>"><?= Alquiler::ACCIONES[$nuevo]; ?></option>
                                                <?php endforeach; ?>
                                                <?php if ($a->getEstado() === Alquiler::DEVUELTO): ?>
                                                    <option value="archivar">Archivar alquiler</option>
                                                <?php endif; ?>
                                            </select>
                                            <i class="fa-solid fa-chevron-down pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-sm" aria-hidden="true"></i>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                    <?php endforeach;
                    endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="p-4 bg-white rounded-3xl border border-slate-200 shadow-md">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">Alquileres Anteriores</h2>
            <span class="rounded-xl bg-slate-100 px-4 py-2 text-sm font-bold text-slate-600">
                Total: <?= count($anteriores); ?>
            </span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="hidden lg:table-cell p-2">ID</th>
                        <th class="p-2">Alumno</th>
                        <th class="p-2">Equipos</th>
                        <th class="hidden md:table-cell p-2">Fechas</th>
                        <th class="hidden md:table-cell p-2">Importe</th>
                        <th class="p-2 text-right">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($anteriores)): ?>
                        <tr>
                            <td colspan="6" class="p-4 text-center text-slate-400">Todavía no hay alquileres anteriores.</td>
                        </tr>
                    <?php else: foreach ($anteriores as $a): ?>
                        <tr class="border-b border-slate-100">
                            <td class="hidden lg:table-cell p-2 text-slate-400">#<?= $a->getId(); ?></td>
                            <td class="min-w-[8rem] p-2 font-semibold text-slate-800">
                                <?= htmlspecialchars($a->getNombreUsuario(), ENT_QUOTES, 'UTF-8'); ?>
                                <span class="block lg:hidden text-xs font-normal text-slate-400">#<?= $a->getId(); ?></span>
                                <span class="block md:hidden text-xs font-normal text-slate-400">
                                    <?= date('d/m/Y', strtotime($a->getFechaRetiro())); ?> <i class="fa-solid fa-arrow-right mx-1" aria-hidden="true"></i> <?= date('d/m/Y', strtotime($a->getFechaDevolucion())); ?>
                                </span>
                            </td>
                            <td class="max-w-[14rem] p-2 text-xs text-slate-500 md:max-w-[20rem]">
                                <div class="line-clamp-2">
                                <?php foreach (Alquiler::get_detalle($a->getId()) as $d): ?>
                                    <?= (int) $d['cantidad']; ?> x <?= htmlspecialchars($d['nombre'], ENT_QUOTES, 'UTF-8'); ?><br>
                                <?php endforeach; ?>
                                </div>
                            </td>
                            <td class="hidden md:table-cell p-2 text-xs whitespace-nowrap">
                                <?= $a->getFechaRetiro(); ?> <i class="fa-solid fa-arrow-right mx-1" aria-hidden="true"></i> <?= $a->getFechaDevolucion(); ?>
                            </td>
                            <td class="hidden md:table-cell p-2 whitespace-nowrap">
                                $<?= number_format($a->getMontoTotal(), 0, ',', '.'); ?>
                            </td>
                            <td class="p-2 text-right">
                                <span class="px-2 py-1 rounded-full text-xs font-bold <?= $a->getEstadoColor(); ?>">
                                    <?= $a->getEstadoTexto(); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>