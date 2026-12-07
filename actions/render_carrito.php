<?php
require_once "../functions/autoload.php";
header('carrito-icono-cantidad: ' . Carrito::cantidad_total());
include "../includes/carrito_contenido.php";