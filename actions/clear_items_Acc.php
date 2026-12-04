<?php
require_once "../functions/autoload.php";

Carrito::clear();

header('Location: ../index.php?p=productos&open_cart=1');
exit;