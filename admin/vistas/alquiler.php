<?php
$alquileres = Alquiler::todos();
$productos  = Alquiler::estado_productos();
echo Alerta::get_alertas();
?>

<section class="py-8 space-y-8">

    <div class="p-4 bg-gradient-to-b from-white to-indigo-50/60 rounded-3xl border border-slate-200 shadow-md">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">Administración de Alquileres</h2>
            <span class="bg-indigo-100 text-indigo-700 font-bold px-4 py-2 rounded-xl text-sm">
                Total: <?= count($alquileres); ?>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="p-2">ID</th>
                        <th class="p-2">Alumno</th>
                        <th class="p-2">Equipos</th>
                        <th class="p-2">Fechas</th>
                        <th class="p-2">Estado</th>
                        <th class="p-2">Importe</th>
                        <th class="p-2 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($alquileres)): ?>
                        <tr>
                            <td colspan="7" class="p-4 text-center text-slate-400">No hay alquileres registrados.</td>
                        </tr>
                        <?php else: foreach ($alquileres as $a): ?>
                            <tr class="border-b border-slate-100 hover:bg-indigo-50/50 transition">
                                <td class="p-2 text-slate-400">#<?= $a->getId(); ?></td>
                                <td class="p-2"><?= $a->getNombreUsuario(); ?></td>
                                <td class="p-2 text-xs">
                                    <?php foreach (Alquiler::get_detalle($a->getId()) as $d): ?>
                                        <?= $d['cantidad']; ?> x <?= $d['nombre']; ?><br>
                                    <?php endforeach; ?>
                                </td>
                                <td class="p-2 text-xs whitespace-nowrap">
                                    <?= $a->getFechaRetiro(); ?> → <?= $a->getFechaDevolucion(); ?>
                                </td>
                                <td class="p-2">
                                    <span class="px-2 py-1 rounded-full text-xs font-bold <?= $a->getEstadoColor(); ?>">
                                        <?= $a->getEstadoTexto(); ?>
                                    </span>
                                    <?php if ($a->estaAtrasado()): ?>
                                        <span class="px-2 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                            Atrasado <?= $a->diasAtraso(); ?> <?= $a->diasAtraso() === 1 ? 'día' : 'días'; ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td class="p-2 whitespace-nowrap">
                                    $<?= number_format($a->getMontoTotal(), 0, ',', '.'); ?>
                                    <?php if ($a->getRecargo() > 0): ?>
                                        <span class="text-rose-600 text-xs font-bold">
                                            + $<?= number_format($a->getRecargo(), 0, ',', '.'); ?> recargo
                                        </span>
                                        <strong>= $<?= number_format($a->getTotalFinal(), 0, ',', '.'); ?></strong>
                                    <?php endif; ?>
                                </td>
                                <td class="p-2 text-center">
                                    <?php foreach ($a->transiciones_posibles() as $nuevo): ?>
                                        <form action="actions/editar_estado_acc.php" method="post" class="inline"
                                            <?php if ($nuevo === Alquiler::DEVUELTO && $a->getRecargo() > 0): ?>
                                            onsubmit="return confirm('Se registrará un recargo de $<?= number_format($a->getRecargo(), 0, ',', '.'); ?>. ¿Confirmar devolución?')"
                                            <?php endif; ?>>
                                            <input type="hidden" name="id" value="<?= $a->getId(); ?>">
                                            <input type="hidden" name="estado" value="<?= $nuevo; ?>">
                                            <button type="submit" class="text-xs font-bold px-3 py-1 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700">
                                                <?= Alquiler::ACCIONES[$nuevo]; ?>
                                            </button>
                                        </form>
                                    <?php endforeach; ?>
                                </td>
                            </tr>
                    <?php endforeach;
                    endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <div class="p-4 bg-white rounded-3xl border border-slate-200 shadow-md">
        <h2 class="text-xl font-bold text-slate-800 mb-4">Estado de los equipos</h2>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200 text-xs font-semibold uppercase tracking-wide text-slate-500">
                        <th class="p-2">Equipo</th>
                        <th class="p-2">Stock</th>
                        <th class="p-2">En uso</th>
                        <th class="p-2">Reservadas</th>
                        <th class="p-2">Libres</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($productos as $p): ?>
                        <tr class="border-b border-slate-100">
                            <td class="p-2"><?= $p['nombre']; ?></td>
                            <td class="p-2"><?= $p['stock']; ?></td>
                            <td class="p-2"><?= $p['en_uso']; ?></td>
                            <td class="p-2"><?= $p['reservadas']; ?></td>
                            <td class="p-2 font-bold"><?= $p['libres']; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>