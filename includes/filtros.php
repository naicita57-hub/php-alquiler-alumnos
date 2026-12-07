<?php

$todasCategorias = $todasCategorias ?? Categoria::todasCategorias();
$todasCarreras   = $todasCarreras ?? Carrera::todasCarreras();

$hayFiltro = !empty($fechaRetiro) || !empty($categoriasSel) || !empty($carrerasSel);
$filtrosAbiertos = $hayFiltro && !isset($_GET['aplicar_filtros']);
$pillBase  = 'inline-block px-4 py-2 rounded-full text-sm font-bold cursor-pointer transition-all select-none';
?>

<div class="flex justify-center mb-6 relative z-10">
    <button
        type="button"
        id="btnToggleFiltros"
        class="bg-white/90 backdrop-blur-md border border-slate-200 shadow-sm hover:shadow-md text-slate-700 font-bold px-6 py-2.5 rounded-full text-sm transition-all flex items-center gap-2 cursor-pointer">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4h18M6 12h12M10 20h4" />
        </svg>
        <span>Filtrar Disponibilidad</span>
        <?php if ($hayFiltro): ?>
            <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span>
        <?php endif; ?>
    </button>
</div>


<div
    id="contenedorFiltros"
    class="max-w-3xl mx-auto transition-all duration-300 overflow-hidden relative z-10 <?= $filtrosAbiertos ? 'max-h-[1000px] opacity-100 mb-8' : 'max-h-0 opacity-0 mb-0' ?>">
    <form method="GET" action="index.php" class="bg-white/95 backdrop-blur-md rounded-3xl border border-slate-200/80 p-6 space-y-6 shadow-md">
        <input type="hidden" name="p" value="productos">
        <input type="hidden" name="aplicar_filtros" value="1">

        <!-- 1. Fechas  -->
        <fieldset class="bg-indigo-50/50 p-4 rounded-2xl border border-indigo-100">
            <legend class="text-xs font-bold uppercase text-indigo-600 px-2 mb-1">1. Período de Alquiler *</legend>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Fecha de Retiro *</label>
                    <input
                        type="date"
                        name="fecha_retiro"
                        value="<?= htmlspecialchars($fechaRetiro ?? '') ?>"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-500 mb-1">Fecha de Devolución *</label>
                    <input
                        type="date"
                        name="fecha_devolucion"
                        value="<?= htmlspecialchars($fechaDevolucion ?? '') ?>"
                        class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">
                </div>
            </div>
        </fieldset>

        <!-- Categorías -->
        <fieldset>
            <legend class="text-xs font-bold uppercase text-slate-400 mb-3">2. Categorías (Podés elegir varias)</legend>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($todasCategorias as $cat): ?>
                    <label>
                        <input type="checkbox" name="cat<?= $cat->getIdCategoria(); ?>" class="peer sr-only" <?= in_array((int)$cat->getIdCategoria(), $categoriasSel, true) ? 'checked' : ''; ?>>
                        <span class="<?= $pillBase; ?> bg-indigo-50 text-indigo-600 hover:bg-indigo-100 peer-checked:bg-indigo-600 peer-checked:text-white">
                            <?= htmlspecialchars($cat->getNombreCategoria()); ?>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <!--  Carreras -->
        <fieldset>
            <legend class="text-xs font-bold uppercase text-slate-400 mb-3">3. Carreras (Podés elegir varias)</legend>
            <div class="flex flex-wrap gap-2">
                <?php foreach ($todasCarreras as $car): ?>
                    <label>
                        <input type="checkbox" name="car<?= $car->getIdCarrera(); ?>" class="peer sr-only" <?= in_array((int)$car->getIdCarrera(), $carrerasSel, true) ? 'checked' : ''; ?>>
                        <span class="<?= $pillBase; ?> bg-emerald-50 text-emerald-600 hover:bg-emerald-100 peer-checked:bg-emerald-600 peer-checked:text-white">
                            <?= htmlspecialchars($car->getNombreCarrera()); ?>
                        </span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>


        <div class="flex gap-3 pt-3 border-t border-slate-100 justify-end">
            <?php if ($hayFiltro): ?>
                <a href="index.php?p=productos" class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold px-4 py-2.5 rounded-xl text-xs transition-colors self-center">
                    Limpiar Filtros
                </a>
            <?php endif; ?>
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold px-6 py-2.5 rounded-xl text-sm transition-colors shadow-sm cursor-pointer">
                Filtrar
            </button>
        </div>
    </form>
</div>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const btn = document.getElementById('btnToggleFiltros');
        const contenedor = document.getElementById('contenedorFiltros');

        btn?.addEventListener('click', () => {
            const estaAbierto = contenedor.classList.contains('max-h-[1000px]');
            if (estaAbierto) {
                contenedor.classList.remove('max-h-[1000px]', 'opacity-100', 'mb-8');
                contenedor.classList.add('max-h-0', 'opacity-0', 'mb-0');
            } else {
                contenedor.classList.remove('max-h-0', 'opacity-0', 'mb-0');
                contenedor.classList.add('max-h-[1000px]', 'opacity-100', 'mb-8');
            }
        });
    });
</script>