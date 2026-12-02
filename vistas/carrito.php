<?php $lineas = Carrito::detalle(); ?>

<?php if (empty($lineas)): ?>
    <p>Tu carrito está vacío.</p>
<?php else: ?>
    <form action="actions/actualizar_cantidades_acc.php" method="post">
        <?php foreach ($lineas as $l): $p = $l['producto']; ?>
            <div>
                <img src="assets/imagenes/<?= $p->getImagen(); ?>" alt="<?= $p->getNombre(); ?>">
                <span><?= $p->getNombre(); ?></span>
                <input type="number" name="cantidad[<?= $p->getId(); ?>]"
                       value="<?= $l['cantidad']; ?>" min="0" max="<?= $p->getStock(); ?>">
                <span>$<?= number_format($l['subtotal_dia'], 0, ',', '.'); ?>/día</span>
                <!-- botón quitar: usar formaction para no anidar forms -->
                <button type="submit" formaction="actions/remove_item_acc.php"
                        name="id_producto" value="<?= $p->getId(); ?>">Quitar</button>
            </div>
        <?php endforeach; ?>

        <p>Total por día: $<?= number_format(Carrito::total_x_dia(), 0, ',', '.'); ?></p>
        <button type="submit">Actualizar cantidades</button>
    </form>

    <form action="actions/clear_items_acc.php" method="post"><button>Vaciar</button></form>
    <a href="index.php?p=checkout">Continuar</a>
<?php endif; ?>