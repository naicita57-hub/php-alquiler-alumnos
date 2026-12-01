<?php
require_once "../../functions/autoload.php";

Autenticacion::log_out();
Alerta::add_alerta('success', 'Cerraste sesión correctamente.');

header('Location: ../index.php?p=login');
exit;