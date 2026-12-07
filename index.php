<?php

require_once "includes/head.php";
require_once "includes/header.php";
?>
<div class="container mx-auto px-4 my-2">
    <?= Alerta::get_alertas(); ?>
</div>
<?php
require_once "vistas/$vista.php";
require_once "includes/carrito_drawer.php";
require_once "includes/footer.php";