<?php 
require_once "../functions/autoload.php";

Carrito::remove_item((int) ($_POST['id_producto'] ?? 0));

$destino = ($_GET['return_to'] ?? '') === 'checkout'
    ? '../index.php?p=checkout'
    : '../index.php?p=productos&open_cart=1';

header('Location: ' . $destino);
exit;