<?php
class Carrito
{
    public static function items(): array
    {
        return $_SESSION['carrito'] ?? [];
    }

    /** Agrega un producto con su período. Si ya estaba, reemplaza cantidad y fechas. */
    public static function add_item(int $id, int $cantidad, string $retiro, string $devolucion): void
    {
        if (!Producto::get_x_id($id) || $cantidad < 1) {
            throw new Exception('El equipo no existe.');
        }
        Checkout::calcular_dias($retiro, $devolucion);   // valida formato, no pasado y máximo de días

        $libres = Alquiler::disponibles($id, $retiro, $devolucion);
        if ($libres < 1) {
            throw new Exception('No hay unidades disponibles en ese período.');
        }

        $_SESSION['carrito'][$id] = [
            'cantidad'         => min($cantidad, $libres),
            'fecha_retiro'     => $retiro,
            'fecha_devolucion' => $devolucion,
        ];
    }

    public static function cambiar_fechas(int $id, string $retiro, string $devolucion): void
    {
        if (!isset($_SESSION['carrito'][$id])) {
            return;
        }
        Checkout::calcular_dias($retiro, $devolucion);
        $_SESSION['carrito'][$id]['fecha_retiro']     = $retiro;
        $_SESSION['carrito'][$id]['fecha_devolucion'] = $devolucion;
    }

    /** Guarda las fechas del formulario del checkout (fechas[id][retiro|devolucion]); ignora las inválidas. */
    public static function aplicar_fechas(array $fechas): void
    {
        foreach ($fechas as $id => $f) {
            try {
                self::cambiar_fechas((int) $id, $f['retiro'] ?? '', $f['devolucion'] ?? '');
            } catch (Exception $e) {
                // fecha inválida: queda la que ya tenía
            }
        }
    }

    public static function remove_item(int $id): void
    {
        unset($_SESSION['carrito'][$id]);
    }

    public static function clear(): void
    {
        $_SESSION['carrito'] = [];
    }

    public static function actualizar_cantidades(array $cantidades): void
    {
        foreach ($cantidades as $id => $cantidad) {
            $id = (int) $id;
            $cantidad = (int) $cantidad;
            if (!isset($_SESSION['carrito'][$id])) {
                continue;
            }
            if ($cantidad < 1) {
                self::remove_item($id);
                continue;
            }
            $linea  = $_SESSION['carrito'][$id];
            $libres = Alquiler::disponibles($id, $linea['fecha_retiro'], $linea['fecha_devolucion']);
            $_SESSION['carrito'][$id]['cantidad'] = max(1, min($cantidad, $libres));
        }
    }

    public static function detalle(): array
    {
        $lineas = [];
        foreach (self::items() as $id => $item) {
            $producto = Producto::get_x_id((int) $id);
            if (!$producto) {
                self::remove_item((int) $id);
                continue;
            }
            $cantidad   = (int) $item['cantidad'];
            $retiro     = $item['fecha_retiro'];
            $devolucion = $item['fecha_devolucion'];
            $dias       = (new DateTime($retiro))->diff(new DateTime($devolucion))->days + 1;

            $lineas[] = [
                'producto'         => $producto,
                'cantidad'         => $cantidad,
                'fecha_retiro'     => $retiro,
                'fecha_devolucion' => $devolucion,
                'dias'             => $dias,
                'subtotal_dia'     => $producto->getPrecio() * $cantidad,
                'subtotal'         => $producto->getPrecio() * $cantidad * $dias,
            ];
        }
        return $lineas;
    }

    public static function total(): float
    {
        return array_sum(array_column(self::detalle(), 'subtotal'));
    }

    public static function cantidad_total(): int
    {
        return array_sum(array_column(self::items(), 'cantidad'));
    }
}