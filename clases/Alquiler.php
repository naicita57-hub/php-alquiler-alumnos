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
    private $fecha_devolucion_real;
    private $recargo;
    public $nombre_usuario;
    public $apellido_usuario;
    public const RECARGO_X_DIA = 1000;
    public const PENDIENTE = 0;
    public const RESERVADO = 1;
    public const EN_USO = 2;
    public const DEVUELTO = 3;
    public const CANCELADO = 4;

    public const ESTADO_INICIAL = self::PENDIENTE;

    public const ESTADOS_ACTIVOS = [self::PENDIENTE, self::RESERVADO, self::EN_USO];

    public const ESTADOS = [
        self::PENDIENTE => ['texto' => 'Pendiente', 'color' => 'bg-amber-100 text-amber-700', 'hex' => '#f59e0b'],
        self::RESERVADO => ['texto' => 'Reservado', 'color' => 'bg-sky-100 text-sky-700', 'hex' => '#0ea5e9'],
        self::EN_USO => ['texto' => 'En uso', 'color' => 'bg-indigo-100 text-indigo-700', 'hex' => '#6366f1'],
        self::DEVUELTO => ['texto' => 'Devuelto', 'color' => 'bg-emerald-100 text-emerald-700', 'hex' => '#10b981'],
        self::CANCELADO => ['texto' => 'Cancelado', 'color' => 'bg-slate-100 text-slate-500', 'hex' => '#94a3b8'],
    ];
    private const TRANSICIONES = [
        self::PENDIENTE => [self::RESERVADO, self::CANCELADO],
        self::RESERVADO => [self::EN_USO, self::CANCELADO],
        self::EN_USO => [self::DEVUELTO],
        self::DEVUELTO => [],
        self::CANCELADO => [],
    ];
    public const ACCIONES = [
        self::RESERVADO => 'Aprobar reserva',
        self::EN_USO => 'Marcar como retirado',
        self::DEVUELTO => 'Marcar como devuelto',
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
        return (int) $this->estado === self::EN_USO && $this->diasAtraso() > 0;
    }

    public function transiciones_posibles(): array
    {
        return self::TRANSICIONES[(int) $this->estado] ?? [];
    }
    public function getFechaDevolucionReal()
    {
        return $this->fecha_devolucion_real;
    }
    public function getTotalFinal(): float
    {
        return (float) $this->monto_total + $this->getRecargo();
    }
    public function getNombreUsuario(): string
    {
        return trim($this->nombre_usuario . ' ' . $this->apellido_usuario);
    }

    /** Todos los alquileres con el nombre del usuario (para el admin) */
    public static function todos(): array
    {
        $conexion = (new Conexion())->getDB();
        $PDOStatement = $conexion->query("SELECT a.*, u.nombre AS nombre_usuario, u.apellido AS apellido_usuario
                                      FROM alquiler a
                                      INNER JOIN usuarios u ON u.id = a.id_usuario
                                      ORDER BY a.fecha_pedido DESC");
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $PDOStatement->fetchAll();
    }

    /** Un alquiler. Si pasás $idUsuario, solo lo devuelve si es de ese usuario */
    public static function get_x_id(int $id, ?int $idUsuario = null): ?Alquiler
    {
        $conexion = (new Conexion())->getDB();
        $sql = "SELECT * FROM alquiler WHERE id = :id";
        $params = ['id' => $id];
        if ($idUsuario !== null) {
            $sql .= " AND id_usuario = :u";
            $params['u'] = $idUsuario;
        }
        $PDOStatement = $conexion->prepare($sql);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute($params);
        return $PDOStatement->fetch() ?: null;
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
            'producto' => $idProducto,
            'devolucion' => $devolucion,
            'retiro' => $retiro,
            'en_uso' => self::EN_USO,
        ]);
        return (int) $PDOStatement->fetchColumn();
    }

    public static function insert(PDO $conexion, int $idUsuario, string $retiro, string $devolucion, float $monto): int
    {
        $PDOStatement = $conexion->prepare("INSERT INTO alquiler
                (id_usuario, fecha_retiro, fecha_devolucion, monto_total, estado)
                VALUES (:u, :ret, :dev, :monto, :estado)");
        $PDOStatement->execute([
            'u' => $idUsuario,
            'ret' => $retiro,
            'dev' => $devolucion,
            'monto' => $monto,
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
        $PDOStatement = $conexion->prepare("SELECT * FROM alquiler WHERE id_usuario = ? ORDER BY fecha_pedido DESC");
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

        if ($nuevo === self::DEVUELTO) {
            $PDOStatement = $conexion->prepare("UPDATE alquiler
                            SET estado = :estado,
                                fecha_devolucion_real = CURDATE(),
                                recargo = GREATEST(DATEDIFF(CURDATE(), fecha_devolucion), 0) * :tarifa
                            WHERE id = :id");
            $PDOStatement->execute(['estado' => $nuevo, 'tarifa' => self::RECARGO_X_DIA, 'id' => $idAlquiler]);
        } else {
            $PDOStatement = $conexion->prepare("UPDATE alquiler SET estado = :estado WHERE id = :id");
            $PDOStatement->execute(['estado' => $nuevo, 'id' => $idAlquiler]);
        }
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
            'en_uso' => self::EN_USO,
            'en_uso2' => self::EN_USO,
            'pend' => self::PENDIENTE,
            'pend2' => self::PENDIENTE,
            'reserv' => self::RESERVADO,
            'reserv2' => self::RESERVADO,
        ]);

        $lista = $PDOStatement->fetchAll();
        foreach ($lista as &$p) {
            $p['libres'] = max(0, $p['stock'] - $p['en_uso'] - $p['reservadas']);
        }
        return $lista;
    }
    /**
     * Días de atraso:
     *  - En uso: desde la fecha pactada hasta hoy (sigue creciendo)
     *  - Devuelto: desde la fecha pactada hasta la devolución real (queda fijo)
     * El día de la fecha de devolución todavía es a tiempo.
     */
    public function diasAtraso(): int
    {
        if ((int) $this->estado === self::EN_USO) {
            $hasta = new DateTime('today');
        } elseif ((int) $this->estado === self::DEVUELTO && $this->fecha_devolucion_real) {
            $hasta = new DateTime($this->fecha_devolucion_real);
        } else {
            return 0;
        }

        $limite = new DateTime($this->fecha_devolucion);
        return $hasta > $limite ? (int) $limite->diff($hasta)->days : 0;
    }

    /** Recargo vigente: en vivo si sigue en uso, el guardado si ya se devolvió */
    public function getRecargo(): float
    {
        if ((int) $this->estado === self::DEVUELTO) {
            return (float) $this->recargo;
        }
        return $this->diasAtraso() * self::RECARGO_X_DIA;
    }

    public static function para_calendario(?int $idUsuario = null): array
    {
        $conexion = (new Conexion())->getDB();
        $query = "SELECT id, fecha_retiro, fecha_devolucion, estado FROM alquiler WHERE estado <> :cancelado";
        $params = ['cancelado' => self::CANCELADO];
        if ($idUsuario !== null) {
            $query .= " AND id_usuario = :u";
            $params['u'] = $idUsuario;
        }
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute($params);

        $eventos = [];
        foreach ($PDOStatement->fetchAll(PDO::FETCH_ASSOC) as $a) {
            $hoy = date('Y-m-d');
            $atrasado = (int) $a['estado'] === self::EN_USO && $a['fecha_devolucion'] < $hoy;
            $fin = $atrasado ? $hoy : $a['fecha_devolucion'];

            $eventos[] = [
                'id' => $a['id'],
                'title' => 'Alquiler #' . $a['id'] . ' · ' . ($atrasado ? 'ATRASADO' : self::ESTADOS[$a['estado']]['texto']),
                'start' => $a['fecha_retiro'],
                'end' => date('Y-m-d', strtotime($fin . ' +1 day')),
                'color' => $atrasado ? '#e11d48' : (self::ESTADOS[$a['estado']]['hex'] ?? '#64748b'),
            ];
        }
        return $eventos;
    }
}
