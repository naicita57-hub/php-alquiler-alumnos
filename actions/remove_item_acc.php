<?php 
require_once "../functions/autoload.php";

if (($_GET['return_to'] ?? '') === 'checkout') {
    Carrito::aplicar_fechas($_POST['fechas'] ?? []);
};

Carrito::remove_item((int) ($_POST['id_producto'] ?? 0));

$destino = ($_GET['return_to'] ?? '') === 'checkout'
    ? '../index.php?p=checkout'
    : '../index.php?p=productos&open_cart=1';

header('Location: ' . $destino);
exit;