<?php
require_once "../../functions/autoload.php";
Autenticacion::verify_admin('../index.php?p=login');

try {
    Alquiler::cambiar_estado((int) ($_POST['id'] ?? 0), (int) ($_POST['estado'] ?? -1));
    Alerta::add_alerta('success', 'Estado actualizado.');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
}
header('Location: ../index.php?p=alquiler');
exit;