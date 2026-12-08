<?php
class Carrito
{
    public static function items(): array
    {
        return $_SESSION['carrito'] ?? [];
    }

    public static function add_item(int $id, int $cantidad = 1, ?string $fechaRetiro = null, ?string $fechaDevolucion = null): void
    {
        $producto = Producto::get_x_id($id);
        if (!$producto || $cantidad < 1) {
            return;
        }
        $nueva = (self::items()[$id] ?? 0) + $cantidad;
        $_SESSION['carrito'][$id] = min($nueva, $producto->getStock());

        if ($fechaRetiro !== null && $fechaDevolucion !== null) {
            $_SESSION['carrito_fechas'][$id] = [
                'retiro' => $fechaRetiro,
                'devolucion' => $fechaDevolucion,
            ];
        }
    }

    public static function remove_item(int $id): void
    {
        unset($_SESSION['carrito'][$id]);
        unset($_SESSION['carrito_fechas'][$id]);
    }

    public static function clear(): void
    {
        $_SESSION['carrito'] = [];
        $_SESSION['carrito_fechas'] = [];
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
            } else {
                $producto = Producto::get_x_id($id);
                $_SESSION['carrito'][$id] = $producto ? min($cantidad, $producto->getStock()) : 0;
            }
        }
    }

    public static function detalle(): array
    {
        $lineas = [];
        foreach (self::items() as $id => $cantidad) {
            $producto = Producto::get_x_id((int) $id);
            if (!$producto) {
                self::remove_item($id);
                continue;
            }
            $fechas = $_SESSION['carrito_fechas'][$id] ?? [];
            $lineas[] = [
                'producto'     => $producto,
                'cantidad'     => $cantidad,
                'subtotal_dia' => $producto->getPrecio() * $cantidad,
                'fecha_retiro' => $fechas['retiro'] ?? null,
                'fecha_devolucion' => $fechas['devolucion'] ?? null,
            ];
        }
        return $lineas;
    }

    public static function total_x_dia(): float
    {
        return array_sum(array_column(self::detalle(), 'subtotal_dia'));
    }

    public static function cantidad_total(): int
    {
        return array_sum(self::items());
    }
}