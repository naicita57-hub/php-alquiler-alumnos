<?php
require_once "../../functions/autoload.php";

$email    = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

$nivel = Autenticacion::log_in($email, $password);

if ($nivel === null) {
    header('Location: ../index.php?p=login');
} elseif ($nivel === 'admin') {
    header('Location: ../admin/index.php?p=inicio');
} else {
    header('Location: ../index.php?p=inicio');
}
exit;