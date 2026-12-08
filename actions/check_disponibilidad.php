<?php
require_once "../functions/autoload.php";
header('Content-Type: application/json');

$idProducto = (int) ($_GET['id_producto'] ?? 0);
$retiro     = $_GET['fecha_retiro'] ?? null;
$devolucion = $_GET['fecha_devolucion'] ?? null;

$producto = Producto::get_x_id($idProducto);

if (!$producto) {
    echo json_encode(['success' => false, 'mensaje' => 'Producto no encontrado']);
    exit;
}

try {
    $conexion   = (new Conexion())->getDB();
    $stockTotal = (int) $producto->getStock();
    $activos    = implode(',', Alquiler::ESTADOS_ACTIVOS);

    $hoy       = date('Y-m-d');
    $limite30  = date('Y-m-d', strtotime('+30 days'));

    $query = "SELECT a.estado, d.fecha_retiro, d.fecha_devolucion, d.cantidad
            FROM detalle_alquiler d
            JOIN alquiler a ON a.id = d.id_alquiler
            WHERE d.id_producto = :id
              AND a.estado IN ($activos)
              AND d.fecha_devolucion_real IS NULL 
              AND (
                    (d.fecha_retiro <= :fin AND d.fecha_devolucion >= :inicio)
                    OR (a.estado = :en_uso AND d.fecha_devolucion < :inicio2)
              )";

    $PDOStatement = $conexion->prepare($query);
    $PDOStatement->execute([
        'id'      => $idProducto,
        'inicio'  => $hoy,
        'inicio2' => $hoy,
        'fin'     => $limite30,
        'en_uso'  => Alquiler::EN_USO,
    ]);
    $reservas = $PDOStatement->fetchAll(PDO::FETCH_ASSOC);

    $mapaOcupacion = [];
    foreach ($reservas as $res) {
        // En uso y vencido: la unidad sigue afuera, ocupa todos los días hasta que vuelva
        $vencido = (int) $res['estado'] === Alquiler::EN_USO && $res['fecha_devolucion'] < $hoy;
        $cur = new DateTime($vencido ? $hoy : max($res['fecha_retiro'], $hoy));
        $end = new DateTime($vencido ? $limite30 : min($res['fecha_devolucion'], $limite30));

        while ($cur <= $end) {
            $dStr = $cur->format('Y-m-d');
            $mapaOcupacion[$dStr] = ($mapaOcupacion[$dStr] ?? 0) + (int) $res['cantidad'];
            $cur->modify('+1 day');
        }
    }

    $diasStatus = [];
    $cur = new DateTime($hoy);
    $end = new DateTime($limite30);
    while ($cur <= $end) {
        $dStr = $cur->format('Y-m-d');
        $ocup = $mapaOcupacion[$dStr] ?? 0;
        $disp = max(0, $stockTotal - $ocup);

        $diasStatus[$dStr] = [
            'disponibles' => $disp,
            'ocupadas'    => $ocup,
            'agotado'     => $disp === 0
        ];
        $cur->modify('+1 day');
    }

    $rangoInfo = null;
    if ($retiro && $devolucion) {
        $reservadas  = Alquiler::unidades_reservadas($conexion, $idProducto, $retiro, $devolucion);
        $disponibles = max(0, $stockTotal - $reservadas);
        $rangoInfo   = [
            'disponibles' => $disponibles,
            'reservadas'  => $reservadas,
            'disponible'   => $disponibles > 0
        ];
    }

    echo json_encode([
        'success'    => true,
        'stockTotal' => $stockTotal,
        'dias'       => $diasStatus,
        'rango'      => $rangoInfo
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'mensaje' => $e->getMessage()]);
}
exit;
