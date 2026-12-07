<?php
require_once "../functions/autoload.php";

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$nivel = Autenticacion::log_in($email, $password);

if ($nivel === null) {
    header('Location: ../index.php?p=login');
} elseif ($nivel === 'admin') {
    unset($_SESSION['volver_a']);
    header('Location: ../admin/index.php?p=inicio');
} else {
    $destino = $_SESSION['volver_a'] ?? 'index.php?p=inicio';
    unset($_SESSION['volver_a']);
    header('Location: ../' . $destino);
}
exit;