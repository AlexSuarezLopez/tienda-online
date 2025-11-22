<?php

use config\Config;
use services\UsersService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/services/UsersService.php';
require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/config/Config.php';

$session = SessionService::getInstance();
$config = Config::getInstance();
$usersService = new UsersService($config->db);
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = filter_input(INPUT_POST, 'username', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);

    if (!$username || !$password) {
        $error = "Por favor, completa todos los campos.";
    } else {
        try {
            $user = $usersService->authenticate($username, $password);
            // Autenticación exitosa
            if ($user) {
                $isAdmin = in_array('ADMIN', array_map('strtoupper', $user->roles));
                $session->login($user->username, $isAdmin);
                $session->set('roles', $user->roles);
                header("Location: index.php");
                exit;
            } else {
                $error = "Usuario o contraseña no válidos.";
            }
        
    } catch (Exception $e) {
            $error = 'Error en el sistema: ' . $e->getMessage();
        }
}

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi tiendecita Login</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <link href="favicon.png" rel="icon" type="image/png">

</head>
<body>


<?php
$hide_header_links = true;
require_once 'header.php';
?>

<div class="container mt-5">
    <h2>Login</h2>
    <form action="login.php" method="post">
        <div class="form-group">
            <label for="username">Usuario:</label>
            <input type="text" class="form-control" id="username" name="username" required style="background-color: #c3c3e4ff;">
        </div>
        <div class="form-group">
            <label for="password">Contraseña:</label>
            <input type="password" class="form-control" id="password" name="password" required style="background-color: #c3c3e4ff;">
        </div>
        <?php if ($error): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <p><?php endif; ?>
        <button type="submit" class="btn btn-primary">Iniciar Sesión</button>
        <a href="index.php" class="btn btn-secondary">Volver</a>
    </form>

</div>
<br>
<br>
<br>
<?php require_once 'footer.php'; ?>
</body>
</html>