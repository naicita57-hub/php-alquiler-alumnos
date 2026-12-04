<?php
require_once "../functions/autoload.php";

$id       = (int) ($_POST['id_producto'] ?? 0);
$cantidad = max(1, (int) ($_POST['cantidad'] ?? 1));

if (Producto::get_x_id($id)) {
    Carrito::add_item($id, $cantidad);
    Alerta::add_alerta('success', 'Equipo agregado al carrito.');
} else {
    Alerta::add_alerta('danger', 'El equipo no existe.');
}
header('Location: ../index.php?p=detalle&id=' . $id . '&open_cart=1');
exit;