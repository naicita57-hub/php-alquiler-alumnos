<?php
class Usuario
{
    private $id;
    private $nombre;
    private $apellido;
    private $email;
    private $clave;
    private $id_nivel;
    private $nivel;

    private const SELECT = "SELECT u.id,
                                    u.nombre,
                                    u.apellido,
                                    u.email,
                                    u.clave,
                                    u.id_nivel,
                                    n.nivel
                            FROM usuarios AS u
                            LEFT JOIN niveles AS n ON u.id_nivel = n.id";

    public function getId()
    {
        return $this->id;
    }
    public function getNombre()
    {
        return $this->nombre;
    }
    public function getApellido()
    {
        return $this->apellido;
    }
    public function getEmail()
    {
        return $this->email;
    }
    public function getClave()
    {
        return $this->clave;
    }
    public function getIdNivel()
    {
        return $this->id_nivel;
    }
    public function getNivel()
    {
        return $this->nivel;
    }

    public static function todos(): array
    {
        $conexion = (new Conexion())->getDB();
        $activos  = implode(',', Alquiler::ESTADOS_ACTIVOS);

        $query = "SELECT u.id, u.nombre, u.apellido, u.email, u.id_nivel, n.nivel,
                    (SELECT COUNT(*) FROM alquiler a
                      WHERE a.id_usuario = u.id) AS total_alquileres,
                    (SELECT COUNT(*) FROM alquiler a
                      WHERE a.id_usuario = u.id AND a.estado IN ($activos)) AS alquileres_activos,
                    (SELECT MAX(a.fecha_pedido) FROM alquiler a
                      WHERE a.id_usuario = u.id) AS ultimo_pedido,
                    (SELECT COUNT(DISTINCT d.id_alquiler)
                       FROM detalle_alquiler d
                       INNER JOIN alquiler a ON a.id = d.id_alquiler
                      WHERE a.id_usuario = u.id
                        AND a.estado = :en_uso
                        AND d.fecha_retiro_real IS NOT NULL
                        AND d.fecha_devolucion_real IS NULL
                        AND d.fecha_devolucion < CURDATE()) AS con_atraso
                  FROM usuarios AS u
                  LEFT JOIN niveles AS n ON n.id = u.id_nivel
                  ORDER BY u.apellido ASC, u.nombre ASC";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_ASSOC);
        $PDOStatement->execute(['en_uso' => Alquiler::EN_USO]);
        return $PDOStatement->fetchAll();
    }

    public static function get_x_email(string $email): ?Usuario
    {
        $conexion = (new Conexion())->getDB();
        $query = self::SELECT . " WHERE u.email = :email";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute(['email' => $email]);

        $resultado = $PDOStatement->fetch();
        return $resultado ?: null;
    }

    public static function insert(string $nombre, string $apellido, string $email, string $claveHash): void
    {
        $conexion = (new Conexion())->getDB();
        $query = "INSERT INTO usuarios (nombre, apellido, email, clave, id_nivel)
                  VALUES (:nombre, :apellido, :email, :clave,
                          (SELECT id FROM niveles WHERE nivel = 'usuario' LIMIT 1))";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            'nombre'   => $nombre,
            'apellido' => $apellido,
            'email'    => $email,
            'clave'    => $claveHash,
        ]);
    }
}
