<?php
use services\SessionService;

require_once __DIR__ . '/services/SessionService.php';

// Iniciamos el servicio de sesión
$session = SessionService::getInstance();

// Cerramos sesión completamente
$session->logout();

// Por si acaso, destruimos la sesión PHP nativa (seguridad extra)
if (session_status() === PHP_SESSION_ACTIVE) {
    session_unset();
    session_destroy();
}

// Redirigimos al inicio o login
header('Location: index.php');
exit;
?>