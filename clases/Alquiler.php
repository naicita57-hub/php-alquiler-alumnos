<?php
class Alquiler
{
    private $id;
    private $id_usuario;
    private $fecha_pedido;
    private $fecha_retiro;
    private $fecha_devolucion;
    private $monto_total;
    private $estado;
    public const PENDIENTE = 0;
    public const RESERVADO = 1;
    public const EN_USO    = 2;
    public const DEVUELTO  = 3;
    public const CANCELADO = 4;

    public const ESTADO_INICIAL = self::PENDIENTE;

    public const ESTADOS_ACTIVOS = [self::PENDIENTE, self::RESERVADO, self::EN_USO];
    
    public ?string $fecha_devolucion_real = null;
    public float $recargo = 0.0;



    public const ESTADOS = [
        self::PENDIENTE => ['texto' => 'Pendiente', 'color' => 'bg-amber-100 text-amber-700',     'hex' => '#f59e0b'],
        self::RESERVADO => ['texto' => 'Reservado', 'color' => 'bg-sky-100 text-sky-700',         'hex' => '#0ea5e9'],
        self::EN_USO    => ['texto' => 'En uso',    'color' => 'bg-indigo-100 text-indigo-700',   'hex' => '#6366f1'],
        self::DEVUELTO  => ['texto' => 'Devuelto',  'color' => 'bg-emerald-100 text-emerald-700', 'hex' => '#10b981'],
        self::CANCELADO => ['texto' => 'Cancelado', 'color' => 'bg-slate-100 text-slate-500',     'hex' => '#94a3b8'],
    ];
    private const TRANSICIONES = [
        self::PENDIENTE => [self::RESERVADO, self::CANCELADO],
        self::RESERVADO => [self::EN_USO, self::CANCELADO],
        self::EN_USO    => [self::DEVUELTO],
        self::DEVUELTO  => [],
        self::CANCELADO => [],
    ];
    public const ACCIONES = [
        self::RESERVADO => 'Aprobar reserva',
        self::EN_USO    => 'Marcar como retirado',
        self::DEVUELTO  => 'Marcar como devuelto',
        self::CANCELADO => 'Cancelar',
    ];

    public function getId()
    {
        return $this->id;
    }
    public function getFechaPedido()
    {
        return $this->fecha_pedido;
    }
    public function getFechaRetiro()
    {
        return $this->fecha_retiro;
    }
    public function getFechaDevolucion()
    {
        return $this->fecha_devolucion;
    }
    public function getMontoTotal()
    {
        return $this->monto_total;
    }
    public function getEstado(): int
    {
        return (int) $this->estado;
    }
    public function getEstadoTexto(): string
    {
        return self::ESTADOS[$this->estado]['texto'] ?? '—';
    }
    public function getEstadoColor(): string
    {
        return self::ESTADOS[$this->estado]['color'] ?? '';
    }
    public function estaAtrasado(): bool
    {
        return (int) $this->estado === self::EN_USO
            && $this->fecha_devolucion < date('Y-m-d');
    }

    public function transiciones_posibles(): array
    {
        return self::TRANSICIONES[(int) $this->estado] ?? [];
    }

    /** Unidades de un producto ocupadas por otros alquileres que se pisan con el rango */
        public static function unidades_reservadas(PDO $conexion, int $idProducto, string $retiro, string $devolucion): int
    {
        $activos = implode(',', self::ESTADOS_ACTIVOS);

        $query = "SELECT COALESCE(SUM(d.cantidad), 0)
                  FROM detalle_alquiler d
                  INNER JOIN alquiler a ON a.id = d.id_alquiler
                  WHERE d.id_producto = :producto
                    AND a.estado IN ($activos)
                    AND (
                          (a.fecha_retiro <= :devolucion AND a.fecha_devolucion >= :retiro)
                          OR (a.estado = :en_uso AND a.fecha_devolucion < CURDATE())
                    )";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            'producto'   => $idProducto,
            'devolucion' => $devolucion,
            'retiro'     => $retiro,
            'en_uso'     => self::EN_USO,
        ]);
        return (int) $PDOStatement->fetchColumn();
    }

    public static function insert(PDO $conexion, int $idUsuario, string $retiro, string $devolucion, float $monto): int
    {
        $PDOStatement = $conexion->prepare("INSERT INTO alquiler
                (id_usuario, fecha_retiro, fecha_devolucion, monto_total, estado)
                VALUES (:u, :ret, :dev, :monto, :estado)");
        $PDOStatement->execute([
            'u'      => $idUsuario,
            'ret'    => $retiro,
            'dev'    => $devolucion,
            'monto'  => $monto,
            'estado' => self::ESTADO_INICIAL,
        ]);
        return (int) $conexion->lastInsertId();
    }

    public static function insert_detalle(PDO $conexion, int $idAlquiler, int $idProducto, float $precio, int $cantidad): void
    {
        $PDOStatement = $conexion->prepare("INSERT INTO detalle_alquiler (id_alquiler, id_producto, precio, cantidad)
                            VALUES (?, ?, ?, ?)");
        $PDOStatement->execute([$idAlquiler, $idProducto, $precio, $cantidad]);
    }

    /** Alquileres de un usuario (para la vista "Mis alquileres") */
    public static function get_x_usuario(int $idUsuario): array
    {
        $conexion = (new Conexion())->getDB();
        $PDOStatement = $conexion->prepare("SELECT * FROM alquiler WHERE id_usuario = ? ORDER BY fecha_retiro ASC");
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([$idUsuario]);
        return $PDOStatement->fetchAll();
    }
  


    /** Productos de un alquiler (para mostrar el detalle) */
    public static function get_detalle(int $idAlquiler): array
    {
        $conexion = (new Conexion())->getDB();
        $PDOStatement = $conexion->prepare("SELECT d.cantidad, d.precio, p.id AS id_producto, p.nombre, p.imagen
                            FROM detalle_alquiler d
                            INNER JOIN producto p ON p.id = d.id_producto
                            WHERE d.id_alquiler = ?");
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([$idAlquiler]);
        return $PDOStatement->fetchAll();
    }

    public static function cambiar_estado(int $idAlquiler, int $nuevo): void
    {
         $conexion = (new Conexion())->getDB();

        $PDOStatement = $conexion->prepare("SELECT estado FROM alquiler WHERE id = ?");
        $PDOStatement->execute([$idAlquiler]);
        $actual = $PDOStatement->fetchColumn();

        if ($actual === false) {
            throw new Exception('El alquiler no existe.');
        }
        if (!in_array($nuevo, self::TRANSICIONES[(int) $actual] ?? [], true)) {
            throw new Exception('Ese cambio de estado no está permitido.');
        }

        $PDOStatement = $conexion->prepare("UPDATE alquiler SET estado = ? WHERE id = ?");
        $PDOStatement->execute([$nuevo, $idAlquiler]);
    }

    public static function estado_productos(): array
    {
        $conexion = (new Conexion())->getDB();
        $query = "SELECT p.id, p.nombre, p.stock,
                    COALESCE(SUM(CASE WHEN a.estado = :en_uso THEN d.cantidad END), 0) AS en_uso,
                    COALESCE(SUM(CASE WHEN a.estado IN (:pend, :reserv) THEN d.cantidad END), 0) AS reservadas
                  FROM producto p
                  LEFT JOIN detalle_alquiler d ON d.id_producto = p.id
                  LEFT JOIN alquiler a ON a.id = d.id_alquiler
                       AND a.estado IN (:en_uso2, :pend2, :reserv2)
                  GROUP BY p.id, p.nombre, p.stock
                  ORDER BY p.nombre";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([
            'en_uso'  => self::EN_USO,   'en_uso2' => self::EN_USO,
            'pend'    => self::PENDIENTE, 'pend2'  => self::PENDIENTE,
            'reserv'  => self::RESERVADO, 'reserv2' => self::RESERVADO,
        ]);

        $lista = $PDOStatement->fetchAll();
        foreach ($lista as &$p) {
            $p['libres'] = max(0, $p['stock'] - $p['en_uso'] - $p['reservadas']);
        }
        return $lista;
    }
   
    /**
 * Devuelve productos disponibles en las fehcas.
 */
public static function getDisponibles(string $fechaRetiro, string $fechaDevolucion): array
{
    $conexion = (new Conexion())->getDB();

    // Usamos la constante de estados activos que definió tu compañera (0, 1, 2)
    $activos = implode(',', self::ESTADOS_ACTIVOS);

    $query = "SELECT p.* 
              FROM producto AS p
              WHERE p.id NOT IN (
                  SELECT da.id_producto 
                  FROM alquiler AS a
                  INNER JOIN detalle_alquiler AS da ON a.id = da.id_alquiler
                  WHERE a.estado IN ($activos)
                    AND a.fecha_retiro <= :devolucion 
                    AND a.fecha_devolucion >= :retiro
              )";

    $PDOStatement = $conexion->prepare($query);
    $PDOStatement->setFetchMode(PDO::FETCH_CLASS, Producto::class);
    $PDOStatement->execute([
        'devolucion' => $fechaDevolucion,
        'retiro'     => $fechaRetiro
    ]);

    return $PDOStatement->fetchAll();
}

}