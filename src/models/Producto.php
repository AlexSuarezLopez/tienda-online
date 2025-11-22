<?php

namespace models;

use Ramsey\Uuid\Uuid;

class Producto
{
    private $id;
    private $uuid;
    private $nombre;
    private $categoria_id;
    private $categoriaNombre;
    private $descripcion;
    private $imagen;
    private $precio;

    public function __construct(
        $id = null,
        $uuid = null,
        $nombre = null,
        $categoria_id = null,
        $categoriaNombre = null,
        $descripcion = null,
        $imagen = 'https://via.placeholder.com/150',
        $precio = 0.0
    ) {
        $this->id = $id;
        $this->uuid = $uuid ?? $this->generateUUID();
        $this->nombre = $nombre;
        $this->categoria_id = $categoria_id;
        $this->categoriaNombre = $categoriaNombre;
        $this->descripcion = $descripcion;
        $this->imagen = $imagen;
        $this->precio = $precio;
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getUuid()
    {
        return $this->uuid;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getCategoriaId()
    {
        return $this->categoria_id;
    }

    public function getCategoriaNombre()
    {
        return $this->categoriaNombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getImagen()
    {
        return $this->imagen;
    }

    public function getPrecio()
    {
        return $this->precio;
    }

    // Magic methods
    public function __get($name)
    {
        return $this->$name;
    }

    public function __set($name, $value)
    {
        $this->$name = $value;
    }

    // UUID generator
    private function generateUUID()
    {
        return Uuid::uuid4()->toString();
    }
}

?>