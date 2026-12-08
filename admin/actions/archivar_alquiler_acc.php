<?php
require_once "../../functions/autoload.php";
Autenticacion::verify_admin('../index.php?p=login');

try {
    Alquiler::archivar((int) ($_POST['id'] ?? 0));
    Alerta::add_alerta('success', 'Alquiler archivado correctamente.');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
}

header('Location: ../index.php?p=alquiler');
exit;
