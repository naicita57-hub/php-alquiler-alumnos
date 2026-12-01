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

    /**
     * Busca un usuario (con su nivel) por email
     */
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

    /**
     * Registra un usuario público (nivel "usuario"). La clave ya viene hasheada.
     */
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
