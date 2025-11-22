<?php
use config\Config;
use services\ProductosService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/models/Producto.php';

$session = SessionService::getInstance();

// Control de permisos: solo admins
if (!$session->isAdmin()) {
    echo "<script>alert('No tienes permisos para acceder a esta página.'); window.location='index.php';</script>";
    exit;
}

$config = Config::getInstance();
$productosService = new ProductosService($config->db);

// Validar ID en URL
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<script>alert('ID de producto inválido.'); window.location='index.php';</script>";
    exit;
}

$id = intval($_GET['id']);
$producto = $productosService->findById($id);

if (!$producto) {
    echo "<script>alert('Producto no encontrado.'); window.location='index.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Imagen - Mi tiendecita</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <link href="/favicon.png" rel="icon" type="image/png">
</head>
<body>

<?php
$hide_header_links = true; // si quieres ocultar links de header como en login
require_once 'header.php';
?>

<div class="container mt-5" style="max-width: 600px;">
    <h2>Actualizar Imagen del Producto</h2>

    <div class="mb-3">
        <p><strong>ID:</strong> <?php echo htmlspecialchars($producto->id); ?></p>
        <p><strong>Categoría:</strong> <?php echo htmlspecialchars($producto->categoriaNombre); ?></p>
        <p><strong>Descripción:</strong> <br> <?php echo nl2br(htmlspecialchars($producto->descripcion)); ?></p>
    </div>

    <div class="mb-3">
        <p><strong>Imagen actual:</strong></p>
        <?php
            $imgPath = $producto->imagen;
            $fullPath = __DIR__ . '/' . $imgPath;
            $version = file_exists($fullPath) ? filemtime($fullPath) : time();
        ?>
        <img src="<?php echo htmlspecialchars($imgPath . '?v=' . $version); ?>" 
        alt="Imagen actual" 
        class="img-fluid rounded" 
        style="max-height: 250px;">
    </div>

    <form action="update_image_file.php" method="post" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $producto->id; ?>">

        <div class="form-group">
            <label for="imagen">Selecciona nueva imagen (JPEG/PNG):</label>
            <input type="file" name="imagen" id="imagen" class="form-control-file" accept=".jpg,.jpeg,.png,.webp" required
                   style="background-color: #c3c3e4ff;">
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Imagen</button>
        <a href="index.php" class="btn btn-secondary">Volver al listado</a>
    </form>
</div>

<br><br><br>

<?php require_once 'footer.php'; ?>
</body>
</html>