<?php
use config\Config;
use services\ProductosService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';

$session = SessionService::getInstance();

// Verificar permisos
if (!$session->isAdmin()) {
    echo "<script>
        alert('No tienes permisos para eliminar productos.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

// Verificar parámetro del producto
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_STRING);

if (empty($id)) {
    echo "<script>
        alert('ID de producto no válido.');
        window.location.href = 'index.php';
    </script>";
    exit;
}

$config = Config::getInstance();
$productosService = new ProductosService($config->db);

try {
    // Intentar eliminar el producto
    $productosService->deleteById($id);

    echo "<script>
        alert('Producto eliminado correctamente.');
        window.location.href = 'index.php';
    </script>";
} catch (Exception $e) {
    echo "<script>
        alert('Error al eliminar el producto: " . addslashes($e->getMessage()) . "');
        window.location.href = 'index.php';
    </script>";
}
exit;
?>
