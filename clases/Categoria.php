<?php
class Categoria
{
    private $id;
    private $nombre;

    public function getIdCategoria()
    {
        return $this->id;
    }

    public function getNombreCategoria()
    {
        return $this->nombre;
    }

    public static function todasCategorias(): array
    {
        $conexion = (new Conexion())->getDB();
        $query = "SELECT * FROM categorias";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute();

        $lista = $PDOStatement->fetchAll();

        return $lista;
    }

    public static function insert(string $nombre)
    {
        $conexion = (new Conexion())->getDB();
        $query = "INSERT INTO categorias (`nombre`) VALUES (:nombre)";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            'nombre' => $nombre
        ]);
    }

    public static function get_x_id(int $id): ?Categoria
    {
        $conexion = (new Conexion())->getDB();
        $query = "SELECT * FROM categorias WHERE id = :id";

        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->setFetchMode(PDO::FETCH_CLASS, self::class);
        $PDOStatement->execute(["id" => $id]);

        $resultado = $PDOStatement->fetch();

        return !empty($resultado) ? $resultado : null;
    }

    public function edit(string $nombre)
    {
        $conexion = (new Conexion())->getDB();
        $query = "UPDATE categorias SET nombre = :nombre
          WHERE id = :id";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            "nombre"   => $nombre,
            "id"            => $this->id
        ]);
    }

    public function delete()
    {
        $conexion = (new Conexion())->getDB();
        $query = "DELETE FROM categorias WHERE id = :id";
        $PDOStatement = $conexion->prepare($query);
        $PDOStatement->execute([
            "id"            => $this->id
        ]);
    }
}
