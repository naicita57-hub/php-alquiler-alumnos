<?php
require_once "../../functions/autoload.php";

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$nivel = Autenticacion::log_in($email, $password);

if ($nivel === 'admin') {
    header('Location: ../index.php?p=inicio');
} else {
    if ($nivel !== null) {
        Autenticacion::log_out();
        Alerta::add_alerta('warning', 'Esta cuenta no tiene permisos de administrador.');
    }
    header('Location: ../index.php?p=login');
}
exit;