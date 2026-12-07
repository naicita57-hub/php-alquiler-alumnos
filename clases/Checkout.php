<?php
class Checkout
{
    private const MAX_DIAS = 15;

    public static function calcular_dias(string $retiro, string $devolucion): int
    {
        $r = DateTime::createFromFormat('Y-m-d', $retiro);
        $d = DateTime::createFromFormat('Y-m-d', $devolucion);
        if (!$r || !$d || $r->format('Y-m-d') !== $retiro || $d->format('Y-m-d') !== $devolucion) {
            throw new Exception('Las fechas no son válidas.');
        }
        if ($r < new DateTime('today')) {
            throw new Exception('La fecha de retiro no puede ser anterior a hoy.');
        }
        if ($d < $r) {
            throw new Exception('La devolución no puede ser anterior al retiro.');
        }
        $dias = $r->diff($d)->days + 1;
        if ($dias > self::MAX_DIAS) {
            throw new Exception('El alquiler no puede superar los ' . self::MAX_DIAS . ' días.');
        }
        return $dias;
    }

       public static function procesar(int $idUsuario, array $fechasPorProducto): int
    {
        $items = Carrito::items();
        ksort($items);
        if (empty($items)) {
            throw new Exception('Tu carrito está vacío.');
        }

        $conexion = (new Conexion())->getDB();
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        try {
            $conexion->beginTransaction();

            $totalGeneral = 0;
            $lineas = [];

            // recorriendo a cada uno 
            foreach ($items as $idProducto => $item) {
                $cant = is_array($item) ? (int)$item['cantidad'] : (int)$item;
                
                // Leer las fechas desde el form 
                $retiro     = $fechasPorProducto[$idProducto]['retiro'] ?? '';
                $devolucion = $fechasPorProducto[$idProducto]['devolucion'] ?? '';

                $dias = self::calcular_dias($retiro, $devolucion);

                // Bloqueo de concurrencia FOR UPDATE
                $PDOStatement = $conexion->prepare("SELECT nombre, precio, stock FROM producto WHERE id = ? FOR UPDATE");
                $PDOStatement->execute([$idProducto]);
                $p = $PDOStatement->fetch(PDO::FETCH_ASSOC);

                if (!$p) {
                    throw new Exception('Uno de los equipos del carrito ya no existe.');
                }

                // validacion EXACTLY por las fechas y la cantidad disponible
                $libres = (int)$p['stock'] - Alquiler::unidades_reservadas($conexion, (int)$idProducto, $retiro, $devolucion);
                if ($cant > $libres) {
                    throw new Exception("No hay stock disponible de \"{$p['nombre']}\" para el período {$retiro} al {$devolucion} (quedan " . max($libres, 0) . ").");
                }

                $subtotalItem = (float)$p['precio'] * $cant * $dias;
                $totalGeneral += $subtotalItem;

                $lineas[] = [
                    'id'         => (int)$idProducto,
                    'precio'     => (float)$p['precio'],
                    'cantidad'   => $cant,
                    'retiro'     => $retiro,
                    'devolucion' => $devolucion
                ];
            }

            // rango del pedido 
            $minRetiro = min(array_column($lineas, 'retiro'));
            $maxDevol  = max(array_column($lineas, 'devolucion'));

            $idAlquiler = Alquiler::insert($conexion, $idUsuario, $minRetiro, $maxDevol, $totalGeneral);
            foreach ($lineas as $l) {
                Alquiler::insert_detalle($conexion, $idAlquiler, $l['id'], $l['precio'], $l['cantidad'], $l['retiro'], $l['devolucion']);
            }

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }

        Carrito::clear();
        return $idAlquiler;
    }
}