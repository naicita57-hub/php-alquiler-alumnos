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

    public static function procesar(int $idUsuario, string $retiro, string $devolucion): int
    {
        $items = Carrito::items();
        if (empty($items)) {
            throw new Exception('Tu carrito está vacío.');
        }
        $dias = self::calcular_dias($retiro, $devolucion);

        $conexion = (new Conexion())->getDB();
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        try {
            $conexion->beginTransaction();

            $lineas = [];
            $totalPorDia = 0;

            foreach ($items as $idProducto => $cantidad) {
                // bloquea la fila hasta el commit: evita vender dos veces la última unidad
                $PDOStatement = $conexion->prepare("SELECT nombre, precio, stock FROM producto WHERE id = ? FOR UPDATE");
                $PDOStatement->execute([$idProducto]);
                $p = $PDOStatement->fetch(PDO::FETCH_ASSOC);

                if (!$p) {
                    throw new Exception('Uno de los equipos del carrito ya no existe.');
                }

                $libres = (int) $p['stock'] - Alquiler::unidades_reservadas($conexion, (int) $idProducto, $retiro, $devolucion);
                if ($cantidad > $libres) {
                    throw new Exception("No hay disponibilidad de \"{$p['nombre']}\" para esas fechas (quedan " . max($libres, 0) . ").");
                }

                $lineas[] = ['id' => (int) $idProducto, 'precio' => (float) $p['precio'], 'cantidad' => (int) $cantidad];
                $totalPorDia += $p['precio'] * $cantidad;
            }

            $idAlquiler = Alquiler::insert($conexion, $idUsuario, $retiro, $devolucion, $totalPorDia * $dias);
            foreach ($lineas as $l) {
                Alquiler::insert_detalle($conexion, $idAlquiler, $l['id'], $l['precio'], $l['cantidad']);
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
