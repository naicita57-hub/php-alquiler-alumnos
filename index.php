<?php

require_once "config.php";
require_once __DIR__ . '/functions/autoload.php'; 
$seccion = isset($_GET['p']) ? $_GET['p'] : 'inicio';

$secciones_validas = ["inicio", "productos", "contacto", "alumnas", "detalle", "enviado"];
if (!in_array($seccion, $secciones_validas)) {
    $seccion = '404';
}

require_once "includes/head.php";
require_once "includes/header.php";
?>
<div class="container mx-auto px-4 my-2 relative z-10">
    <?= Alerta::get_alertas(); ?>
</div>
<?php
require_once "vistas/$seccion.php";
?>
</main>
<?php
require_once "includes/carrito_drawer.php";
require_once "includes/footer.php";
