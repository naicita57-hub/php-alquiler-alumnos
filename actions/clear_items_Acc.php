<?php
require_once "../functions/autoload.php";

Carrito::clear();

header('Location: ../index.php?p=carrito');
exit;