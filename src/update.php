<?php

use config\Config;
use models\Producto;
use services\ProductosService;
use services\CategoriasService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/models/Producto.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/services/CategoriasService.php';
require_once __DIR__ . '/services/SessionService.php';

$session = SessionService::getInstance();

// Solo administradores
if (!$session->isAdmin()) {
    echo "<script>alert('No tienes permisos para editar productos'); window.location.href='index.php';</script>";
    exit;
}

$config = Config::getInstance();
$productosService = new ProductosService($config->db);
$categoriasService = new CategoriasService($config->db);

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    echo "<script>alert('ID de producto no válido'); window.location.href='index.php';</script>";
    exit;
}

// Obtener producto
$producto = $productosService->findById($id);
if (!$producto) {
    echo "<script>alert('Producto no encontrado'); window.location.href='index.php';</script>";
    exit;
}

$categorias = $categoriasService->findAll();
$errores = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $categoria_id = filter_input(INPUT_POST, 'categoria_id', FILTER_SANITIZE_STRING);
    $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $precio = filter_input(INPUT_POST, 'precio', FILTER_VALIDATE_FLOAT);

    // Validaciones
    if (empty($nombre)) $errores['nombre'] = "El nombre es obligatorio.";
    if (empty($categoria_id)) $errores['categoria_id'] = "Seleccione una categoría válida.";
    if (empty($descripcion)) $errores['descripcion'] = "La descripción no puede estar vacía.";
    if ($precio === false || $precio < 0) $errores['precio'] = "El precio debe ser mayor o igual a cero.";

    if (count($errores) === 0) {
        // Solo actualizar campos editables, nunca tocar UUID
        $producto->nombre = $nombre;
        $producto->categoria_id = $categoria_id;
        $producto->descripcion = $descripcion;
        $producto->precio = $precio;

        // DEBUG opcional: verificar UUID antes de actualizar
        // echo '<pre>'; print_r($producto); echo '</pre>'; exit;


        try {
            $productosService->update($producto);
            echo "<script>alert('Producto actualizado correctamente'); window.location.href='details.php?id={$producto->id}';</script>";
            exit;
        } catch (Exception $e) {
            $errores['general'] = "Error al actualizar el producto: " . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Editar Producto</title>
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<style>
    .formulario-editar { background-color: #f7f7fc; border-radius: 10px; padding: 25px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
</style>
<link href="/favicon.png" rel="icon" type="image/png">
</head>
<body>

<?php require_once 'header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-6 formulario-editar">
            <h2 class="text-center mb-4">Editar Producto</h2>
            <form method="post" action="update.php?id=<?php echo htmlspecialchars($producto->id); ?>">
                <div class="form-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" class="form-control" value="<?php echo htmlspecialchars($producto->nombre); ?>">
                    <?php if (isset($errores['nombre'])): ?><small class="text-danger"><?php echo htmlspecialchars($errores['nombre']); ?></small><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="categoria_id">Categoría:</label>
                    <select id="categoria_id" name="categoria_id" class="form-control">
                        <option value="">Seleccione una categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?php echo $categoria->getId(); ?>" <?php if ($producto->categoria_id == $categoria->getId()) echo 'selected'; ?>>
                                <?php echo htmlspecialchars($categoria->getNombre()); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (isset($errores['categoria_id'])): ?><small class="text-danger"><?php echo htmlspecialchars($errores['categoria_id']); ?></small><?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="descripcion">Descripción:</label>
                    <textarea id="descripcion" name="descripcion" class="form-control" rows="5"><?php echo htmlspecialchars($producto->descripcion); ?></textarea>
                    <?php if (isset($errores['descripcion'])): ?>
                        <small class="text-danger"><?php echo htmlspecialchars($errores['descripcion']); ?></small>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label for="precio">Precio:</label>
                    <input type="text" id="precio" name="precio" class="form-control" value="<?php echo htmlspecialchars($producto->precio); ?>">
                    <?php if (isset($errores['precio'])): ?><small class="text-danger"><?php echo htmlspecialchars($errores['precio']); ?></small><?php endif; ?>
                </div>
                <?php if (isset($errores['general'])): ?><div class="alert alert-danger"><?php echo htmlspecialchars($errores['general']); ?></div><?php endif; ?>
                <div class="text-center mt-4">
                    <button type="submit" class="btn btn-primary btn-block">Guardar cambios</button>
                    <a href="index.php" class="btn btn-secondary btn-block mt-2">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
</body>
</html>
