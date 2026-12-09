<?php
require_once "../functions/autoload.php";

$id         = (int) ($_POST['id_producto'] ?? 0);
$cantidad   = max(1, (int) ($_POST['cantidad'] ?? 1));
$retiro     = $_POST['fecha_retiro'] ?? '';
$devolucion = $_POST['fecha_devolucion'] ?? '';

try {
    Carrito::add_item($id, $cantidad, $retiro, $devolucion);
    Alerta::add_alerta('success', 'Equipo agregado al carrito.');
    $agregado = true;
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
    $agregado = false;
}
$redirect = '../index.php?p=detalle&id=' . $id;
if ($agregado) {
    $redirect .= '&open_cart=1';
}
header('Location: ' . $redirect);
exit;