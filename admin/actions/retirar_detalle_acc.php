<?php
require_once "../../functions/autoload.php";
Autenticacion::verify_admin('../index.php?p=login');

try {
    Alquiler::retirar_detalle((int) ($_POST['id_detalle'] ?? 0));
    Alerta::add_alerta('success', 'Producto marcado como retirado.');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
}
header('Location: ../index.php?p=alquiler');
exit;