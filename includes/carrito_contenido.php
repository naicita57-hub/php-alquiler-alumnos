<?php
// includes/carrito_contenido.php
$lineas   = Carrito::detalle();
$total = Carrito::total();
$hayItems = !empty($lineas);
?>

<?php if (!$hayItems): ?>
    <div class="h-full flex flex-col items-center justify-center text-center p-6 space-y-4">
        <div class="w-16 h-16 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
            </svg>
        </div>
        <div>
            <h4 class="font-bold text-slate-700">El carrito está vacío</h4>
            <p class="text-xs text-slate-400 mt-1">Explorá el catálogo y elegí los insumos para tu alquiler.</p>
        </div>
    </div>
<?php else: ?>

    <form class="form-carrito-ajax space-y-4" action="actions/actualizar_cantidades_acc.php" method="post">
        <?php foreach ($lineas as $l): $p = $l['producto']; ?>
            <div class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-3 rounded-2xl relative">
                <img src="assets/imagenes/<?= htmlspecialchars($p->getImagen()); ?>" alt="<?= htmlspecialchars($p->getNombre()); ?>" class="w-16 h-16 object-cover rounded-xl border border-slate-200 bg-white">

                <div class="flex-1 min-w-0">
                    <h4 class="text-sm font-bold text-slate-800 truncate"><?= htmlspecialchars($p->getNombre()); ?></h4>
                    <p class="text-[11px] text-slate-500 mt-0.5"><?= date('d/m', strtotime($l['fecha_retiro'])); ?> → <?= date('d/m', strtotime($l['fecha_devolucion'])); ?> (<?= (int) $l['dias']; ?> d)</p>
                    <p class="text-xs font-semibold text-indigo-600">$<?= number_format($l['subtotal'], 0, ',', '.'); ?></p>
                    <div class="flex items-center gap-2 mt-2">
                        <label class="text-[11px] text-slate-400">Cant:</label>
                        <input type="number" name="cantidad[<?= $p->getId(); ?>]" value="<?= (int)$l['cantidad']; ?>" min="1" max="<?= max(1, Alquiler::disponibles($p->getId(), $l['fecha_retiro'], $l['fecha_devolucion'])); ?>"" class=" w-16 bg-white border border-slate-200 rounded-lg px-2 py-1 text-xs text-center font-bold text-slate-700">
                    </div>
                </div>

                <button type="submit" formaction="actions/remove_item_acc.php" name="id_producto" value="<?= $p->getId(); ?>" class="btn-quitar-item p-2 text-slate-300 hover:text-red-500 rounded-lg cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                    </svg>
                </button>
            </div>
        <?php endforeach; ?>

        <div class="pt-4 border-t border-slate-100 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-slate-500">Total estimado:</span>
                <span class="text-xl font-black text-slate-800">$<?= number_format($total, 0, ',', '.'); ?></span>
            </div>
            <button type="submit" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold py-2.5 rounded-xl text-xs cursor-pointer">
                Actualizar cantidades
            </button>
            <a href="index.php?p=checkout" class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-3 rounded-xl text-sm text-center">
                Continuar al Checkout
            </a>
        </div>
    </form>

    <form class="form-carrito-ajax text-center pt-2" action="actions/clear_items_acc.php" method="post">
        <button type="submit" class="text-xs text-slate-400 hover:text-red-500 underline cursor-pointer">Vaciar todo el carrito</button>
    </form>
<?php endif; ?>