<?php
require_once "../../functions/autoload.php";
Autenticacion::verify_admin('../index.php?p=login');

try {
    Alquiler::devolver_detalle((int) ($_POST['id_detalle'] ?? 0));
    Alerta::add_alerta('success', 'Producto marcado como devuelto.');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
}
header('Location: ../index.php?p=alquiler');
exit;