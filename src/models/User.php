<?php

namespace models;

class Usuario
{
    public $id;
    public $email;
    public $password;
    public $username;
    public $roles = [];
    


    public function __construct($id = null, $email = null, $password = null, $username = null, $roles = [])
    {
        $this->id = $id;
        $this->email = $email;
        $this->password = $password;
        $this->username = $username;
        $this->roles = is_array($roles) ? $roles : [$roles];
    }

    // Getters
    public function getId()
    {
        return $this->id;
    }

    public function getEmail()
    {
        return $this->email;
    }

    public function getPassword()
    {
        return $this->password;
    }

    public function getUsername()
    {
        return $this->username;
    }

    public function getRoles()
    {
        return $this->roles;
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


    // Método opcional para hashear contraseñas antes de guardarlas
    public function setPassword($password)
    {
        $this->password = password_hash($password, PASSWORD_BCRYPT);
    }

    // Verificar contraseñas
    public function verifyPassword($password)
    {
        return password_verify($password, $this->password);
    }
}

?>