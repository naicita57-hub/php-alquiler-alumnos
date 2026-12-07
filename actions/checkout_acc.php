<?php
require_once "../functions/autoload.php";

Autenticacion::verify('../index.php?p=login');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?p=checkout');
    exit;
}

$fechasPorProducto = $_POST['fechas'] ?? [];
Carrito::aplicar_fechas($fechasPorProducto);

try {
    $idAlquiler = Checkout::procesar($_SESSION['loggedIn']['id'], $fechasPorProducto);
    Alerta::add_alerta('success', 'Tu pedido fue registrado con éxito.');
    header('Location: ../index.php?p=mis_alquileres&id=' . $idAlquiler);
} catch (PDOException $e) {
    Alerta::add_alerta('danger', 'No se pudo procesar el pedido. Intentá de nuevo.');
    header('Location: ../index.php?p=checkout');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
    header('Location: ../index.php?p=checkout');
}
exit;
