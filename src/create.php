<?php

use config\Config;
use models\Producto;
use services\CategoriasService;
use services\ProductosService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/services/CategoriasService.php';

$session = $sessionService = SessionService::getInstance();
if (!$session->isAdmin()) {
    echo "<script type='text/javascript'>
        alert('No tienes permisos para crear un producto');
        window.location.href = 'index.php';
    </script>";
    exit;
}

$config = Config::getInstance();
$categoriasService = new CategoriasService($config->db);
$productosService = new ProductosService($config->db);
$categorias = $categoriasService->findAll();

$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_SANITIZE_STRING);
    $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);

    // ✅ Validaciones
    if (empty($nombre)) {
        $errores['nombre'] = "El nombre del producto es obligatorio.";
    }

    if (empty($categoria_id)) {
        $errores['categoria_id'] = "Debe seleccionar una categoría válida.";
    }

    if (empty($descripcion)) {
        $errores['descripcion'] = "La descripción no puede estar vacía.";
    }

    if (!isset($precio) || $precio === '') {
        $errores['precio'] = "El precio es obligatorio.";
    } elseif ($precio === false || $precio < 0) {
        $errores['precio'] = "El precio debe ser un número válido mayor o igual a cero.";
    }

    if (count($errores) === 0) {
        $producto = new Producto();
        $producto->nombre = $nombre;
        $producto->descripcion = $descripcion;
        $producto->categoria_id = $categoria_id;
        $producto->precio = $precio;
        $producto->imagen = 'https://via.placeholder.com/150';

        try {
            // 1️⃣ Guardar producto en base de datos
            $productosService->save($producto);

            // 2️⃣ Obtener el producto recién creado (por UUID)
            $stmt = $config->db->prepare("SELECT * FROM productos WHERE uuid = :uuid");
            $stmt->bindValue(':uuid', $producto->uuid, PDO::PARAM_STR);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            $productoId = $row ? $row['id'] : null;

            // 3️⃣ Si se subió una imagen, procesarla
            if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['imagen'];
                $allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
                $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

                $fileMime = mime_content_type($file['tmp_name']);
                $fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

                if (in_array($fileMime, $allowedMimeTypes) && in_array($fileExt, $allowedExtensions)) {
                    $uploadDir = __DIR__ . '/uploads/';
                    if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

                    $newFileName = $producto->uuid . '.' . $fileExt;
                    $destination = $uploadDir . $newFileName;

                    if (move_uploaded_file($file['tmp_name'], $destination)) {
                        $producto->imagen = 'uploads/' . $newFileName;
                        $producto->id = $productoId;
                        $productosService->update($producto);
                    }
                }
            }

            echo "<script type='text/javascript'>
                alert('Producto creado exitosamente');
                window.location.href = 'index.php';
            </script>";

        } catch (Exception $e) {
            $errores['general'] = "Error al guardar el producto: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto - Mi Tiendecita</title>

    <!-- Bootstrap -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
          integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z"
          crossorigin="anonymous">

    <link href="favicon.png" rel="icon" type="image/png">
</head>
<body>

<?php require_once 'header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <h2 class="text-center mb-4">Crear Producto</h2>

            <form method="post" action="create.php" enctype="multipart/form-data"
                  class="p-4 border rounded shadow-sm" style="background-color: #f7f7fc;">

                <!-- Nombre -->
                <div class="form-group">
                    <label for="nombre">Nombre del producto:</label>
                    <input type="text" class="form-control" id="nombre" name="nombre"
                           style="background-color: #c3c3e4ff;"
                           value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>">
                    <?php if (isset($errores['nombre'])): ?>
                        <small class="text-danger"><?php echo htmlspecialchars($errores['nombre']); ?></small>
                    <?php endif; ?>
                </div>

                <!-- Categoría -->
                <div class="form-group">
                    <label for="categoria_id">Categoría:</label>
                    <select id="categoria_id" name="categoria_id" class="form-control" style="background-color: #c3c3e4ff;">
                        <option value="">Seleccione una categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo htmlspecialchars($categoria->getId()); ?>"
                                <?php if (isset($categoria_id) && $categoria_id == $categoria->getId()) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($categoria->getNombre()); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errores['categoria_id'])): ?>
                        <small class="text-danger"><?php echo htmlspecialchars($errores['categoria_id']); ?></small>
                    <?php endif; ?>
                </div>

                <!-- Descripción -->
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea class="form-control" id="descripcion" name="descripcion"
                        style="background-color: #c3c3e4ff;"
                        rows="4"><?php echo isset($descripcion) ? htmlspecialchars($descripcion) : ''; ?></textarea>
                    <?php if (isset($errores['descripcion'])): ?>
                        <small class="text-danger"><?php echo htmlspecialchars($errores['descripcion']); ?></small>
                    <?php endif; ?>
                </div>

                <!-- Precio -->
                <div class="form-group">
                    <label for="precio">Precio:</label>
                    <input type="text" class="form-control" id="precio" name="precio"
                           style="background-color: #c3c3e4ff;"
                           value="<?php echo isset($precio) ? htmlspecialchars($precio) : ''; ?>">
                    <?php if (isset($errores['precio'])): ?>
                        <small class="text-danger"><?php echo htmlspecialchars($errores['precio']); ?></small>
                    <?php endif; ?>
                </div>

                <!-- ✅ Imagen -->
                <div class="form-group">
                    <label for="imagen">Imagen del producto (opcional):</label>
                    <input type="file" class="form-control-file" id="imagen" name="imagen" accept="image/*">
                </div>

                <?php if (isset($errores['general'])): ?>
                    <div class="alert alert-danger mt-3">
                        <?php echo htmlspecialchars($errores['general']); ?>
                    </div>
                <?php endif; ?>

                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-block">Crear Producto</button>
                    <a href="index.php" class="btn btn-secondary btn-block mt-2">Cancelar</a>
                </div>
            </form>
                  
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>

</body>
</html>
