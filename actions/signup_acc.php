<?php
require_once "../functions/autoload.php";

$nombre    = trim($_POST['nombre'] ?? '');
$apellido  = trim($_POST['apellido'] ?? '');
$email     = trim($_POST['email'] ?? '');
$password  = $_POST['password'] ?? '';
$password2 = $_POST['password2'] ?? '';

if ($nombre === '' || $apellido === '' || $email === '' || $password === '') {
    Alerta::add_alerta('warning', 'Completá todos los campos.');
    header('Location: ../index.php?p=signup');
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    Alerta::add_alerta('warning', 'El email no es válido.');
    header('Location: ../index.php?p=signup');
    exit;
}
if (strlen($password) < 6) {
    Alerta::add_alerta('warning', 'La contraseña debe tener al menos 6 caracteres.');
    header('Location: ../index.php?p=signup');
    exit;
}
if ($password !== $password2) {
    Alerta::add_alerta('warning', 'Las contraseñas no coinciden.');
    header('Location: ../index.php?p=signup');
    exit;
}
if (Usuario::get_x_email($email)) {
    Alerta::add_alerta('warning', 'Ya existe una cuenta con ese email.');
    header('Location: ../index.php?p=signup');
    exit;
}

try {
    Usuario::insert($nombre, $apellido, $email, password_hash($password, PASSWORD_DEFAULT));
    Alerta::add_alerta('success', 'Cuenta creada correctamente. Ya podés iniciar sesión.');
    header('Location: ../index.php?p=login');
} catch (Exception $e) {
    Alerta::add_alerta('danger', 'No se pudo crear la cuenta.');
    header('Location: ../index.php?p=signup');
}
exit;
