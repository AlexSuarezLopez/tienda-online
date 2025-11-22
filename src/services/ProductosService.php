<?php

namespace services;

use models\Producto;
use PDO;
use Ramsey\Uuid\Uuid;

require_once __DIR__ . '/../models/Producto.php';


class ProductosService
{

    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }


    public function findAllWithCategoryName($searchTerm = null)
{
    $sql = "SELECT p.*, c.nombre AS categoria_nombre
            FROM productos p
            LEFT JOIN categorias c ON p.categoria_id = c.id";

    if ($searchTerm) {
        $searchTerm = '%' . strtolower($searchTerm) . '%';
        $sql .= " WHERE LOWER(p.nombre) LIKE :searchTerm
                  OR LOWER(c.nombre) LIKE :searchTerm
                  OR LOWER(p.descripcion) LIKE :searchTerm";
    }

    $sql .= " ORDER BY p.id ASC";

    $stmt = $this->pdo->prepare($sql);

    if ($searchTerm) {
        $stmt->bindValue(':searchTerm', $searchTerm, PDO::PARAM_STR);
    }

    $stmt->execute();

    $productos = [];

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $producto = new Producto(
            $row['id'],
            $row['uuid'],
            $row['nombre'],
            $row['categoria_id'],
            $row['categoria_nombre'],
            $row['descripcion'],
            $row['imagen'],
            $row['precio']
        );

        $productos[] = $producto;
    }

    return $productos;
}




    public function findById($id)
    {
        $sql = "SELECT p.*, c.nombre AS categoria_nombre
        FROM productos p
        LEFT JOIN categorias c ON p.categoria_id = c.id
        WHERE p.id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        $producto = new Producto();
$producto->id = $row['id'];
$producto->uuid = $row['uuid'];
$producto->nombre = $row['nombre'];
$producto->categoria_id = $row['categoria_id'];
$producto->categoriaNombre = $row['categoria_nombre'];
$producto->descripcion = $row['descripcion'];
$producto->imagen = $row['imagen'];
$producto->precio = $row['precio'];
            
        
        return $producto;
    }



    public function deleteById($id)
    {
        $sql = "DELETE FROM productos WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        return $stmt->execute();
    }


    public function update(Producto $producto)
    {
        $sql = "UPDATE productos SET
            nombre = :nombre,
            categoria_id = :categoria_id,
            descripcion = :descripcion,
            imagen = :imagen,
            precio = :precio
        WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':imagen', $producto->imagen, PDO::PARAM_STR);
        $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);
        $stmt->bindValue(':id', $producto->id, PDO::PARAM_INT);

        return $stmt->execute();
    }


    public function save(Producto $producto)
    {
        $sql = "INSERT INTO productos (nombre, uuid, categoria_id, descripcion, imagen, precio)
        VALUES (:nombre, :uuid, :categoria_id, :descripcion, :imagen, :precio)";

        $stmt = $this->pdo->prepare($sql);


        $producto->uuid = Uuid::uuid4()->toString();
        $stmt->bindValue(':uuid', $producto->uuid, PDO::PARAM_STR);
        $stmt->bindValue(':nombre', $producto->nombre, PDO::PARAM_STR);
        $stmt->bindValue(':categoria_id', $producto->categoria_id, PDO::PARAM_INT);
        $stmt->bindValue(':descripcion', $producto->descripcion, PDO::PARAM_STR);
        $stmt->bindValue(':imagen', $producto->imagen, PDO::PARAM_STR);
        $stmt->bindValue(':precio', $producto->precio, PDO::PARAM_STR);

        return $stmt->execute();
    }


}



?>