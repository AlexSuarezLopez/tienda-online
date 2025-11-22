<?php

use config\Config;
use services\ProductosService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/services/SessionService.php';

$session = $sessionService = SessionService::getInstance();
$config = Config::getInstance();
$productosService = new ProductosService($config->db);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    echo "<script>alert('ID de producto no válido'); window.location.href='index.php';</script>";
    exit;
}

// Buscar producto
$producto = $productosService->findById($id);

if (!$producto) {
    echo "<script>alert('Producto no encontrado'); window.location.href='index.php';</script>";
    exit;
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalles del Producto - Mi Tiendecita</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
          integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z"
          crossorigin="anonymous">

    <style>
        .producto-detalle {
            background-color: #f7f7fc;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        .producto-imagen {
            width: 250px;
            height: 250px;
            object-fit: cover;
            border-radius: 8px;
        }

        .table, th, td {
            background-color: #ececec;
        }
    </style>

    <link href="/favicon.png" rel="icon" type="image/png">
</head>
<body>

<?php require_once 'header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 producto-detalle">
            <h2 class="text-center mb-4">Detalles del Producto</h2>

            <div class="text-center mb-4">
                <?php
                    // Versionado inteligente para evitar caché
                    $imgPath = $producto->imagen;
                    $fullPath = __DIR__ . '/' . $imgPath;
                    $version = file_exists($fullPath) ? filemtime($fullPath) : time();
                ?>
                <img src="<?php echo htmlspecialchars($imgPath . '?v=' . $version); ?>"
                     alt="Imagen del producto" class="producto-imagen">
            </div>

            <table class="table table-bordered">
                <tr>
                    <th>ID</th>
                    <td><?php echo htmlspecialchars($producto->id); ?></td>
                </tr>
                <tr>
                    <th>Nombre</th>
                    <td><?php echo htmlspecialchars($producto->nombre); ?></td>
                </tr>
                <tr>
                    <th>Categoría</th>
                    <td><?php echo htmlspecialchars($producto->categoriaNombre); ?></td>
                </tr>
                <tr>
                    <th>Descripción</th>
                    <td><?php echo nl2br(htmlspecialchars($producto->descripcion)); ?></td>
                </tr>
                <tr>
                    <th>Precio</th>
                    <td><?php echo htmlspecialchars(number_format($producto->precio, 2)); ?> €</td>
                </tr>
            </table>

            <div class="text-center mt-4">
                <a href="index.php" class="btn btn-secondary">Volver</a>
            </div>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>

</body>
</html>
