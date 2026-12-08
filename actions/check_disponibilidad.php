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

    // 1. disponibilidad para los porx 30 dias 
    $hoy       = date('Y-m-d');
    $limite30  = date('Y-m-d', strtotime('+30 days'));

    $sql = "SELECT d.fecha_retiro, d.fecha_devolucion, d.cantidad
            FROM detalle_alquiler d
            JOIN alquiler a ON a.id = d.id_alquiler
            WHERE d.id_producto = :id 
              AND a.estado IN ($activos)
              AND d.fecha_retiro <= :fin
              AND d.fecha_devolucion >= :inicio";

    $stmt = $conexion->prepare($sql);
    $stmt->execute([
        'id' => $idProducto,
        'inicio' => $hoy,
        'fin' => $limite30,
    ]);
    $reservas = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // limites sobre cantidad de cuando se peude y eso
    $mapaOcupacion = [];
    foreach ($reservas as $res) {
        $cur = new DateTime(max($res['fecha_retiro'], $hoy));
        $end = new DateTime(min($res['fecha_devolucion'], $limite30));
        
        while ($cur <= $end) {
            $dStr = $cur->format('Y-m-d');
            $mapaOcupacion[$dStr] = ($mapaOcupacion[$dStr] ?? 0) + (int)$res['cantidad'];
            $cur->modify('+1 day');
        }
    }

    // lista de los 30 dias con su disponibilidad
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

    // 2. rango activo verificamos su total del rango a ver si esta ok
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