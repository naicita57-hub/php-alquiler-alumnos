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
    private $archivado;
    public $nombre_usuario;
    public $apellido_usuario;
    public const RESERVADO = 1;
    public const EN_USO = 2;
    public const DEVUELTO = 3;
    public const CANCELADO = 4;

    public const ESTADO_INICIAL = self::RESERVADO;

    public const ESTADOS_ACTIVOS = [self::RESERVADO, self::EN_USO];

    public const ESTADOS = [
        self::RESERVADO => ['texto' => 'Reservado', 'color' => 'bg-sky-100 text-sky-700'],
        self::EN_USO    => ['texto' => 'En uso',    'color' => 'bg-indigo-100 text-indigo-700'],
        self::DEVUELTO  => ['texto' => 'Devuelto',  'color' => 'bg-emerald-100 text-emerald-700'],
        self::CANCELADO => ['texto' => 'Cancelado', 'color' => 'bg-slate-200 text-slate-600'],
    ];

    public const COLOR_ATRASADO = 'bg-orange-500 text-white';

    private const TRANSICIONES = [
        self::RESERVADO => [self::EN_USO, self::CANCELADO],
        self::EN_USO => [self::DEVUELTO, self::CANCELADO],
        self::DEVUELTO => [],
        self::CANCELADO => [],
    ];

    public const ACCIONES = [
        self::EN_USO => 'Retirado',
        self::DEVUELTO => 'Devuelto',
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
    public function getNombreUsuario(): string
    {
        return trim($this->nombre_usuario . ' ' . $this->apellido_usuario);
    }
    public function getMontoTotal()
    {
        return $this->monto_total;
    }

    private static function listar(string $where): array
    {
        $conexion = (new Conexion())->getDB();
        $PDOStatement = $conexion->query("SELECT a.*, u.nombre AS nombre_usuario, u.apellido AS apellido_usuario
                                      FROM alquiler a
                                      INNER JOIN usuarios u ON u.id = a.id_usuario
                                      WHERE $where
                                      ORDER BY a.fecha_pedido DESC");
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        return $PDOStatement->fetchAll();
    }

    public static function activos(): array
    {
        return self::listar('a.archivado = 0 AND a.estado <> ' . self::CANCELADO);
    }

    public static function anteriores(): array
    {
        return self::listar('a.archivado = 1 OR a.estado = ' . self::CANCELADO);
    }

    public static function archivar(int $idAlquiler): void
    {
        $conexion = (new Conexion())->getDB();
        $PDOStatement = $conexion->prepare(
            "UPDATE alquiler
         SET archivado = 1
         WHERE id = ? AND estado = ? AND archivado = 0"
        );
        $PDOStatement->execute([$idAlquiler, self::DEVUELTO]);

        if ($PDOStatement->rowCount() !== 1) {
            throw new Exception('Solo se pueden archivar alquileres devueltos que aún no estén archivados.');
        }
    }

    public static function get_x_id(int $id, ?int $idUsuario = null): ?Alquiler
    {
        $conexion = (new Conexion())->getDB();
        $query = "SELECT * FROM alquiler WHERE id = :id";
        $params = ['id' => $id];
        if ($idUsuario !== null) {
            $query .= " AND id_usuario = :u";
            $params['u'] = $idUsuario;
        }
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute($params);
        return $PDOStatement->fetch() ?: null;
    }

    public static function unidades_reservadas(PDO $conexion, int $idProducto, string $retiro, string $devolucion): int
    {
        $activos = implode(',', self::ESTADOS_ACTIVOS);

        $query = "SELECT COALESCE(SUM(d.cantidad), 0)
              FROM detalle_alquiler d
              INNER JOIN alquiler a ON a.id = d.id_alquiler
              WHERE d.id_producto = :producto
                AND a.estado IN ($activos)
                AND d.fecha_devolucion_real IS NULL 
                AND (
                      (d.fecha_retiro <= :devolucion AND d.fecha_devolucion >= :retiro)
                      OR (a.estado = :en_uso AND d.fecha_retiro_real IS NOT NULL AND d.fecha_devolucion < CURDATE())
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
            'u' => $idUsuario,
            'ret' => $retiro,
            'dev' => $devolucion,
            'monto' => $monto,
            'estado' => self::ESTADO_INICIAL,
        ]);
        return (int) $conexion->lastInsertId();
    }

    public static function insert_detalle(
        PDO $conexion,
        int $idAlquiler,
        int $idProducto,
        float $precio,
        int $cantidad,
        string $retiro,
        string $devolucion
    ): void {
        $PDOStatement = $conexion->prepare(
            "INSERT INTO detalle_alquiler
        (id_alquiler, id_producto, precio, cantidad, fecha_retiro, fecha_devolucion)
        VALUES (?, ?, ?, ?, ?, ?)"
        );

        $PDOStatement->execute([
            $idAlquiler,
            $idProducto,
            $precio,
            $cantidad,
            $retiro,
            $devolucion
        ]);
    }

    public static function get_x_usuario(int $idUsuario): array
    {
        $conexion = (new Conexion())->getDB();
        $PDOStatement = $conexion->prepare("SELECT * FROM alquiler WHERE id_usuario = ? ORDER BY fecha_retiro ASC");
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute([$idUsuario]);
        return $PDOStatement->fetchAll();
    }

    public static function get_detalle(int $idAlquiler): array
    {
        $conexion = (new Conexion())->getDB();

        $query = "SELECT
                d.id,
                d.id_alquiler,
                d.id_producto,
                d.cantidad,
                d.precio,
                d.fecha_retiro,
                d.fecha_devolucion,
                d.fecha_retiro_real,
                d.fecha_devolucion_real,
                p.nombre,
                p.imagen
              FROM detalle_alquiler d
              INNER JOIN producto p ON p.id = d.id_producto
              WHERE d.id_alquiler = ?";

        $PDOStatement = $conexion->prepare($query);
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

                $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        try {
            $conexion->beginTransaction();

            if ($nuevo === self::DEVUELTO) {
                $PDOStatement = $conexion->prepare("UPDATE alquiler
                                SET estado = :estado, fecha_devolucion_real = CURDATE()
                                WHERE id = :id");
            } else {
                $PDOStatement = $conexion->prepare("UPDATE alquiler SET estado = :estado WHERE id = :id");
            }
            $PDOStatement->execute(['estado' => $nuevo, 'id' => $idAlquiler]);

            if ($nuevo === self::EN_USO) {
                $PDOStatement = $conexion->prepare(
                    "UPDATE detalle_alquiler
                     SET fecha_retiro_real = CURDATE()
                     WHERE id_alquiler = ? AND fecha_retiro_real IS NULL"
                );
                $PDOStatement->execute([$idAlquiler]);
            }

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }
            throw $e;
        }
    }

    public static function retirar_detalle(int $idDetalle): void
    {
        $conexion = (new Conexion())->getDB();
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        try {
            $conexion->beginTransaction();

            $PDOStatement = $conexion->prepare(
                "SELECT d.id, d.id_alquiler, d.fecha_retiro_real, a.estado
             FROM detalle_alquiler d
             INNER JOIN alquiler a ON a.id = d.id_alquiler
             WHERE d.id = ?
             FOR UPDATE"
            );

            $PDOStatement->execute([$idDetalle]);
            $detalle = $PDOStatement->fetch(PDO::FETCH_ASSOC);

            if (!$detalle) {
                throw new Exception('El producto del alquiler no existe.');
            }

            $estado = (int) $detalle['estado'];

            if (!in_array($estado, self::ESTADOS_ACTIVOS, true)) {
                throw new Exception('Solo se pueden retirar productos de alquileres reservados o en uso.');
            }

            if ($detalle['fecha_retiro_real'] !== null) {
                throw new Exception('Este producto ya fue retirado.');
            }

            $PDOStatement = $conexion->prepare(
                "UPDATE detalle_alquiler
             SET fecha_retiro_real = CURDATE()
             WHERE id = ?"
            );

            $PDOStatement->execute([$idDetalle]);

            if ($estado === self::RESERVADO) {
                $PDOStatement = $conexion->prepare("UPDATE alquiler SET estado = ? WHERE id = ?");
                $PDOStatement->execute([self::EN_USO, $detalle['id_alquiler']]);
            }

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            throw $e;
        }
    }

    public static function devolver_detalle(int $idDetalle): void
    {
        $conexion = (new Conexion())->getDB();
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        try {
            $conexion->beginTransaction();

            $PDOStatement = $conexion->prepare(
                "SELECT d.id, d.id_alquiler, d.fecha_retiro_real, d.fecha_devolucion_real, a.estado
             FROM detalle_alquiler d
             INNER JOIN alquiler a ON a.id = d.id_alquiler
             WHERE d.id = ?
             FOR UPDATE"
            );

            $PDOStatement->execute([$idDetalle]);
            $detalle = $PDOStatement->fetch(PDO::FETCH_ASSOC);

            if (!$detalle) {
                throw new Exception('El producto del alquiler no existe.');
            }

            if ((int) $detalle['estado'] !== self::EN_USO) {
                throw new Exception('El alquiler todavía no está en uso.');
            }

            if ($detalle['fecha_retiro_real'] === null) {
                throw new Exception('Este producto todavía no fue retirado.');
            }

            if ($detalle['fecha_devolucion_real'] !== null) {
                throw new Exception('Este producto ya fue devuelto.');
            }

            $PDOStatement = $conexion->prepare(
                "UPDATE detalle_alquiler
             SET fecha_devolucion_real = CURDATE()
             WHERE id = ?"
            );

            $PDOStatement->execute([$idDetalle]);

            $PDOStatement = $conexion->prepare(
                "SELECT COUNT(*)
             FROM detalle_alquiler
             WHERE id_alquiler = ?
               AND fecha_devolucion_real IS NULL"
            );

            $PDOStatement->execute([$detalle['id_alquiler']]);
            $pendientes = (int) $PDOStatement->fetchColumn();

            if ($pendientes === 0) {
                $PDOStatement = $conexion->prepare(
                    "UPDATE alquiler
                 SET estado = ?, fecha_devolucion_real = CURDATE()
                 WHERE id = ?"
                );

                $PDOStatement->execute([
                    self::DEVUELTO,
                    $detalle['id_alquiler']
                ]);
            }

            $conexion->commit();
        } catch (Throwable $e) {
            if ($conexion->inTransaction()) {
                $conexion->rollBack();
            }

            throw $e;
        }
    }

    public static function estado_productos(): array
    {
        $conexion = (new Conexion())->getDB();
        $query = "SELECT p.id, p.nombre, p.stock,
                COALESCE(SUM(CASE WHEN a.estado = :en_uso AND d.fecha_retiro_real IS NOT NULL THEN d.cantidad END), 0) AS en_uso,
                COALESCE(SUM(CASE WHEN a.estado = :reserv OR (a.estado = :en_uso3 AND d.fecha_retiro_real IS NULL) THEN d.cantidad END), 0) AS reservadas
              FROM producto p
              LEFT JOIN detalle_alquiler d ON d.id_producto = p.id
                    AND d.fecha_devolucion_real IS NULL
              LEFT JOIN alquiler a ON a.id = d.id_alquiler
                    AND a.estado IN (:en_uso2, :reserv2)
              GROUP BY p.id, p.nombre, p.stock
              ORDER BY p.nombre";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute([
            'en_uso' => self::EN_USO,
            'en_uso2' => self::EN_USO,
            'en_uso3' => self::EN_USO,
            'reserv' => self::RESERVADO,
            'reserv2' => self::RESERVADO,
        ]);

        $lista = $PDOStatement->fetchAll();
        foreach ($lista as &$p) {
            $p['libres'] = max(0, $p['stock'] - $p['en_uso'] - $p['reservadas']);
        }
        return $lista;
    }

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

    public static function libres_x_producto(string $retiro, string $devolucion): array
    {
        $conexion = (new Conexion())->getDB();
        $activos  = implode(',', self::ESTADOS_ACTIVOS);

        $query = "SELECT p.id,
                     GREATEST(p.stock - COALESCE(SUM(r.cantidad), 0), 0) AS libres
              FROM producto p
              LEFT JOIN (
                  SELECT d.id_producto, d.cantidad
                  FROM detalle_alquiler d
                  INNER JOIN alquiler a ON a.id = d.id_alquiler
                  WHERE a.estado IN ($activos)
                  AND d.fecha_devolucion_real IS NULL 
                    AND (
                          (d.fecha_retiro <= :dev AND d.fecha_devolucion >= :ret)
                          OR (a.estado = :en_uso AND d.fecha_retiro_real IS NOT NULL AND d.fecha_devolucion < CURDATE())
                    )
              ) r ON r.id_producto = p.id
              GROUP BY p.id, p.stock";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute(['dev' => $devolucion, 'ret' => $retiro, 'en_uso' => self::EN_USO]);
        return $PDOStatement->fetchAll(PDO::FETCH_KEY_PAIR);
    }

    public static function disponibles(int $idProducto, ?string $retiro = null, ?string $devolucion = null): int
    {
        $producto = Producto::get_x_id($idProducto);
        if (!$producto) {
            return 0;
        }
        $retiro     = $retiro ?: date('Y-m-d');
        $devolucion = $devolucion ?: $retiro;

        $conexion = (new Conexion())->getDB();
        return max(0, (int) $producto->getStock() - self::unidades_reservadas($conexion, $idProducto, $retiro, $devolucion));
    }
}