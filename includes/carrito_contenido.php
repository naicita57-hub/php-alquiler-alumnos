<?php
// includes/carrito_contenido.php
$lineas   = Carrito::detalle();
$totalDia = Carrito::total_x_dia();
$hayItems = !empty($lineas);
?>

<?php if (!$hayItems): ?>
    <div class="h-full flex flex-col items-center justify-center text-center p-6 space-y-4">
        <div class="w-16 h-16 bg-indigo-50 text-indigo-500 rounded-full flex items-center justify-center">
            <i class="fa-solid fa-cart-shopping text-3xl" aria-hidden="true"></i>
        </div>
        <div>
            <h3 class="font-bold text-slate-700">El carrito está vacío</h3>
            <p class="text-xs text-slate-400 mt-1">Explorá el catálogo y elegí los insumos para tu alquiler.</p>
        </div>
    </div>
<?php else: ?>

    <form class="form-carrito-ajax space-y-4" action="actions/actualizar_cantidades_acc.php" method="post">
        <?php foreach ($lineas as $l): $p = $l['producto']; ?>
            <article class="flex items-center gap-4 bg-slate-50 border border-slate-100 p-3 rounded-2xl relative">
                <img src="assets/imagenes/<?= htmlspecialchars($p->getImagen()); ?>" alt="<?= htmlspecialchars($p->getNombre()); ?>" class="w-16 h-16 object-cover rounded-xl border border-slate-200 bg-white">
                
                <div class="flex-1 min-w-0">
                    <h3 class="text-sm font-bold text-slate-800 truncate"><?= htmlspecialchars($p->getNombre()); ?></h3>
                    <p class="text-xs font-semibold text-indigo-600 mt-0.5">$<?= number_format($l['subtotal_dia'], 0, ',', '.'); ?>/día</p>
                    <div class="flex items-center gap-2 mt-2">
                        <label for="cantidad-<?= $p->getId(); ?>" class="text-[11px] text-slate-400">Cant:</label>
                        <input type="number" id="cantidad-<?= $p->getId(); ?>" name="cantidad[<?= $p->getId(); ?>]" value="<?= (int)$l['cantidad']; ?>" min="1" max="<?= (int)$p->getStock(); ?>" class="w-16 bg-white border border-slate-200 rounded-lg px-2 py-1 text-xs text-center font-bold text-slate-700">
                    </div>
                </div>

                <button type="submit" formaction="actions/remove_item_acc.php" name="id_producto" value="<?= $p->getId(); ?>" aria-label="Quitar <?= htmlspecialchars($p->getNombre(), ENT_QUOTES, 'UTF-8'); ?> del carrito" class="btn-quitar-item p-2 text-slate-300 hover:text-red-500 rounded-lg cursor-pointer">
                    <i class="fa-solid fa-trash-can text-base" aria-hidden="true"></i>
                </button>
            </article>
        <?php endforeach; ?>

        <div class="pt-4 border-t border-slate-100 space-y-3">
            <div class="flex justify-between items-center">
                <span class="text-sm font-semibold text-slate-500">Total por día:</span>
                <span class="text-xl font-black text-slate-800">$<?= number_format($totalDia, 0, ',', '.'); ?></span>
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