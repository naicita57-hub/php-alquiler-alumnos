<?php
require_once "../functions/autoload.php";

Autenticacion::verify('../index.php?p=login');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?p=carrito');
    exit;
}

$retiro     = $_POST['fecha_retiro'] ?? '';
$devolucion = $_POST['fecha_devolucion'] ?? '';

try {
    $idAlquiler = Checkout::procesar($_SESSION['loggedIn']['id'], $retiro, $devolucion);
    Alerta::add_alerta('success', 'Tu pedido fue registrado. Queda pendiente de confirmación.');
    header('Location: ../index.php?p=mis_alquileres&id=' . $idAlquiler);
} catch (PDOException $e) {
    Alerta::add_alerta('danger', 'No se pudo procesar el pedido. Intentá de nuevo.');
    header('Location: ../index.php?p=checkout');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
    header('Location: ../index.php?p=checkout');
} catch (Exception $e) {
    Alerta::add_alerta('warning', $e->getMessage());
    header('Location: ../index.php?p=checkout');
    exit;
}
exit;
