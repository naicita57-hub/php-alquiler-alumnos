<?php
Autenticacion::verify();

$lineas = Carrito::detalle();

if (empty($lineas)) { header('Location: index.php?p=carrito'); exit; }
?>
<div id="calendario" class="mb-6"></div>
<form action="actions/checkout_acc.php" method="post">
    <label>Retiro
        <input type="date" id="fecha_retiro" name="fecha_retiro" min="<?= date('Y-m-d'); ?>" required>
    </label>
    <label>Devolución
        <input type="date" id="fecha_devolucion" name="fecha_devolucion" min="<?= date('Y-m-d'); ?>" required>
    </label>

    <!-- resumen: recorrer $lineas igual que en el carrito, solo lectura -->
    <p>Total por día: $<?= number_format(Carrito::total_x_dia(), 0, ',', '.'); ?> (el total final se calcula según los días)</p>

    <button type="submit">Confirmar pedido</button>
</form>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales/es.global.min.js"></script>
<script src="functions/calendar.js"></script>