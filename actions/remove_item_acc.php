<?php 
require_once "../functions/autoload.php";

Carrito::remove_item((int) ($_POST['id_producto'] ?? 0));

header('Location: ../index.php?p=carrito');
exit;