<?php
use services\SessionService;

require_once __DIR__ . '/services/SessionService.php';

// Iniciamos el servicio de sesión
$session = SessionService::getInstance();

// Obtenemos datos básicos
$loggedIn = $session->isLoggedIn();
$username = $session->getUsername();

// Si por alguna razón getUsername devuelve null o vacío, usamos 'Invitado'
$displayName = $loggedIn && !empty($username) ? $username : 'Invitado';

$roles = $session->get('roles') ?? [];

$isAdmin = in_array('ADMIN', $roles);
?>

<header style="
  display: flex;
  align-items: center;
  justify-content: space-between;
  background-color: #071e2fff;
  padding: 10px 20px;
  font-family: Arial, sans-serif;
  border-bottom: 2px solid #ddd;
  color: white;
">
  
  <div style="display: flex; align-items: center; gap: 30px;">
    <img src="/favicon.png" alt="Icono del sitio" style="width: 40px; height: 40px;">
    <h1 style="margin: 0; font-size: 1.5em;">Mi tiendecita</h1>
  </div>

  
    <nav style="display: flex; align-items: center; gap: 25px;">
      <?php if ($loggedIn): ?>
        <a href="logout.php" style="text-decoration: none; color: #e8430cff;">Cerrar sesión</a>
      <?php else: ?>
        <a href="login.php" style="text-decoration: none; color: #e8430cff;">Login</a>
      <?php endif; ?>

      <a href="index.php" style="text-decoration: none; color: #e8430cff;">Productos</a>
      <a href="create.php" style="text-decoration: none; color: #e8430cff;">Nuevo producto</a>

      <span style="font-weight: bold;">
  Perfil:
  <span id="perfil-actual" style="<?php echo $isAdmin ? 'color: yellow; text-decoration: underline;' : ''; ?>">
    <?php echo htmlspecialchars($displayName, ENT_QUOTES, 'UTF-8'); ?>
  </span>
</span>
    </nav>
</header>
