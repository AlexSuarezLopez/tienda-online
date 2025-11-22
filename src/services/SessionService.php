<?php

namespace services;

use Exception;
use models\User;
use PDO;

require_once __DIR__ . '/../models/User.php';


class SessionService
{

    private static $instance;
    private $expireAfterSeconds = 3600; // 1 hour

    private function __construct()
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        $this->checkSessionValidity();
        $this->initSession();
 }


 private function checkSessionValidity()
    {
        if (isset($_SESSION['last_activity'])) {
           $secondsInactive = time() - $_SESSION['last_activity'];
           if ($secondsInactive >= $this->expireAfterSeconds) {
               $this->clear();
           }
        }
    }

    public function clear()
    {
        session_unset();
        session_destroy();
    }


    public function initSession()
    {
        if (!isset($_SESSION['visits'])) {
            $_SESSION['visits'] = 0;
        }

        if (!isset($_SESSION['loggedIn'])) {
            $_SESSION['loggedIn'] = false;
        }

        if (!isset($_SESSION['isAdmin'])) {
            $_SESSION['isAdmin'] = false;
        }

        if (!isset($_SESSION['username'])) {
            $_SESSION['username'] = null;
        }

        if (!isset($_SESSION['lastLoginDate'])) {
            $_SESSION['lastLoginDate'] = null;
        }

        if (isset($_SESSION['visits']) && $_SESSION['loggedIn']) {
            $_SESSION['visits']++;
        }


        $this->refreshLastActivity();

    }


    public function refreshLastActivity()
    {
        $_SESSION['last_activity'] = time();
    }


    public static function getInstance(): SessionService
    {
        if (!isset(self::$instance)) {
            self::$instance = new SessionService();
        }
        return self::$instance;
    }


     public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }


    public function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }


    public function isLoggedIn()
    {
        return $_SESSION['loggedIn'];
    }

    public function isAdmin(): bool
{
    return !empty($_SESSION['isAdmin']) && $_SESSION['isAdmin'] === true;
}

    public function getVisitCount()
    {
        return $_SESSION['visits'];
    }

    public function login($username, $isAdmin)
{
    $_SESSION['loggedIn'] = true;
    $_SESSION['username'] = $username;
    $_SESSION['isAdmin'] = $isAdmin;
    $_SESSION['lastLoginDate'] = date('Y-m-d H:i:s');
    $this->refreshLastActivity();
}

    public function logout()
    {
        $_SESSION['loggedIn'] = false;
        $_SESSION['isAdmin'] = false;
        $_SESSION['username'] = null;
        $_SESSION['visits'] = 0;
        $_SESSION['lastLoginDate'] = null;
    }

    public function getWelcomeMessage()
    {
    return "Listado de Productos Tienda Online";
    }

    public function getUsername()
    {
        return $_SESSION['username'];
    }

    public function getLastLoginDate()
    {
        return $_SESSION['lastLoginDate'];
    }

}

?>