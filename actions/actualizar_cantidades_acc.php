<?php
require_once "../functions/autoload.php";

Carrito::actualizar_cantidades($_POST['cantidad'] ?? []);

header('Location: ../index.php?p=productos&open_cart=1');
exit;