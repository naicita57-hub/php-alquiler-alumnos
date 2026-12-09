<?php
$usuarios = Usuario::todos();

$totalAdmins = count(array_filter($usuarios, fn($u) => $u['nivel'] === 'admin'));
$conActivos  = count(array_filter($usuarios, fn($u) => (int) $u['alquileres_activos'] > 0));
$conAtraso   = count(array_filter($usuarios, fn($u) => (int) $u['con_atraso'] > 0));
?>

<section class="py-8 space-y-6">

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Usuarios</span>
            <p class="text-2xl font-black text-slate-800"><?= count($usuarios); ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Administradores</span>
            <p class="text-2xl font-black text-indigo-600"><?= $totalAdmins; ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Con alquileres activos</span>
            <p class="text-2xl font-black text-emerald-600"><?= $conActivos; ?></p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-4">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-400">Con atraso</span>
            <p class="text-2xl font-black <?= $conAtraso > 0 ? 'text-rose-600' : 'text-slate-800'; ?>"><?= $conAtraso; ?></p>
        </div>
    </div>

    <div class="p-4 bg-gradient-to-b from-white to-indigo-50/60 rounded-3xl border border-slate-200 shadow-md">
        <div class="flex flex-wrap justify-between items-center gap-3 mb-4 pb-3 border-b border-slate-100">
            <h2 class="text-xl font-bold text-slate-800">Administración de Usuarios</h2>
            <input type="search" id="buscarUsuario" placeholder="Buscar por nombre o email..."
                class="w-full sm:w-72 bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm text-slate-700 outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100">
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left text-slate-700">
                <thead>
                    <tr class="border-b border-slate-200">
                        <th class="hidden sm:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">ID</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Usuario</th>
                        <th class="hidden md:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Email</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Nivel</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500 text-center">Alquileres</th>
                        <th class="hidden lg:table-cell p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Último pedido</th>
                        <th class="p-2 text-xs font-semibold uppercase tracking-wide text-slate-500">Situación</th>
                    </tr>
                </thead>
                <tbody id="tablaUsuarios">
                    <?php if (empty($usuarios)): ?>
                        <tr>
                            <td colspan="7" class="p-4 text-center text-slate-400">No hay usuarios registrados.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($usuarios as $u): ?>
                            <?php
                            $nombreCompleto = $u['nombre'] . ' ' . $u['apellido'];
                            $esAdmin = $u['nivel'] === 'admin';
                            ?>
                            <tr class="fila-usuario border-b border-slate-100 hover:bg-indigo-50/50 transition"
                                data-buscar="<?= htmlspecialchars(mb_strtolower($nombreCompleto . ' ' . $u['email'])); ?>">
                                <td class="hidden sm:table-cell p-2 text-slate-400"><?= (int) $u['id']; ?></td>

                                <td class="p-2 min-w-[9rem]">
                                    <span class="font-semibold text-slate-800"><?= htmlspecialchars($nombreCompleto); ?></span>
                                    <span class="md:hidden block text-xs text-slate-400"><?= htmlspecialchars($u['email']); ?></span>
                                </td>

                                <td class="hidden md:table-cell p-2 text-xs">
                                    <a href="mailto:<?= htmlspecialchars($u['email']); ?>" class="text-indigo-600 hover:underline">
                                        <?= htmlspecialchars($u['email']); ?>
                                    </a>
                                </td>

                                <td class="p-2">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold <?= $esAdmin ? 'bg-indigo-100 text-indigo-700' : 'bg-slate-100 text-slate-600'; ?>">
                                        <?= $esAdmin ? 'Administrador' : 'Usuario'; ?>
                                    </span>
                                </td>

                                <td class="p-2 text-center text-sm">
                                    <strong class="text-slate-800"><?= (int) $u['total_alquileres']; ?></strong>
                                    <?php if ((int) $u['alquileres_activos'] > 0): ?>
                                        <span class="block text-[11px] font-semibold text-emerald-600">
                                            <?= (int) $u['alquileres_activos']; ?> en curso
                                        </span>
                                    <?php endif; ?>
                                </td>

                                <td class="hidden lg:table-cell p-2 text-xs text-slate-500 whitespace-nowrap">
                                    <?= $u['ultimo_pedido'] ? date('d/m/Y H:i', strtotime($u['ultimo_pedido'])) : '—'; ?>
                                </td>

                                <td class="p-2 text-xs">
                                    <?php if ((int) $u['con_atraso'] > 0): ?>
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-rose-100 text-rose-700">
                                            <?= (int) $u['con_atraso']; ?> con atraso
                                        </span>
                                    <?php elseif ((int) $u['alquileres_activos'] > 0): ?>
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700">Al día</span>
                                    <?php else: ?>
                                        <span class="text-slate-400">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <tr id="sinResultadosUsuarios" class="hidden">
                            <td colspan="7" class="p-4 text-center text-slate-400">Ningún usuario coincide con la búsqueda.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const buscador = document.getElementById('buscarUsuario');
        const filas = document.querySelectorAll('.fila-usuario');
        const vacio = document.getElementById('sinResultadosUsuarios');

        buscador?.addEventListener('input', () => {
            const q = buscador.value.trim().toLowerCase();
            let visibles = 0;
            filas.forEach(fila => {
                const coincide = fila.dataset.buscar.includes(q);
                fila.classList.toggle('hidden', !coincide);
                if (coincide) visibles++;
            });
            vacio?.classList.toggle('hidden', visibles > 0);
        });
    });
</script>