<?php
require_once "../functions/autoload.php";
header('Content-Type: application/json');

$idUsuario = Autenticacion::es_admin() ? null : (int) ($_SESSION['loggedIn']['id'] ?? 0);
echo json_encode(Alquiler::para_calendario($idUsuario));