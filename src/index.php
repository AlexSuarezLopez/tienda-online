<?php

use config\Config;
use services\ProductosService;
use services\SessionService;

require_once __DIR__ . '/../vendor/autoload.php';

require_once __DIR__ . '/services/SessionService.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/models/Producto.php';




$session = $sessionService = SessionService::getInstance();


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi tiendecita</title>

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"
    integrity="sha384-JcKb8q3iqJ61gNV9KGb8thSsNjpSL0n8PARn9HuZOnIxN0hoP+VmmDGMN5t9UJ0Z" crossorigin="anonymous">

    <link href="favicon.png" rel="icon" type="image/png">

<style>
.producto-imagen {
    width: 150px;
    height: 150px;
    object-fit: cover;  
    border-radius: 5px;
}

.table tbody tr {
    background-color: #f9f9f9;
}

.table tbody tr:nth-child(even) {
    background-color: #ececec;
}
</style>

</head>
<body>


<?php require_once 'header.php'; ?>
<?php
 $config = Config::getInstance();
?>


<!-- Formulario de búsqueda -->
<form action="index.php" class="mb-3" method="get">
    <div class="input-group">
        <input type="text" class="form-control" id="search" name="search" placeholder="Categoría o Nombre del producto"
         value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
        <div class="input-group-append">
            <button class="btn btn-primary" type="submit">Buscar</button>
        </div>
    </div>
</form>


<!-- Tabla de productos -->

<table class="table">
    <thead>
        <tr>
        <th>ID</th>
        <th>Nombre</th>
        <th>Categoría</th>
        <th>Descripción</th>
        <th>Imagen</th>
        <th>Precio</th>
        <th>Acciones</th>
        </tr>
    </thead>
    <tbody>

    <?php
//Obtener el término de búsqueda si existe y no es nula
 
    $searchTerm = $_GET['search'] ?? null;
    $productosService = new ProductosService($config->db);
    $productos = $productosService->findAllWithCategoryName($searchTerm);
    ?>
    <?php foreach ($productos as $producto): ?>
    <tr>
        <td><?php echo htmlspecialchars($producto->id); ?></td>
        <td><?php echo htmlspecialchars($producto->nombre); ?></td>
        <td><?php echo htmlspecialchars($producto->categoriaNombre); ?></td> 
        <td><?php echo nl2br(htmlspecialchars($producto->descripcion)); ?></td>
        <td>
            <?php
                $imgPath = $producto->imagen;
                $fullPath = __DIR__ . '/' . $imgPath;
                $version = file_exists($fullPath) ? filemtime($fullPath) : time();
            ?>
            <img class="producto-imagen" alt="Imagen del producto"
            src="<?php echo htmlspecialchars($imgPath . '?v=' . $version); ?>">
        </td>
        <td><?php echo htmlspecialchars($producto->precio); ?>€</td>
        
        <td>
            <a class="btn btn-primary btn-sm"
               href="details.php?id=<?php echo $producto->id; ?>">Detalles</a>
            
            <?php if ($session->isAdmin()): ?>

                <a class="btn btn-secondary btn-sm"
                href="update.php?id=<?php echo $producto->id; ?>">Editar</a>

                <a class="btn btn-info btn-sm"
                href="update_image.php?id=<?php echo $producto->id; ?>">Imagen</a>

                <a class="btn btn-danger btn-sm"
                   href="delete.php?id=<?php echo $producto->id; ?>"
                   onclick="return confirm('¿Estás seguro de querer eliminar el producto?');">
                   Eliminar
                </a>
            <?php endif; ?>
        </td>
    </tr>
<?php endforeach; ?>

    </tbody>
</table>

<?php require_once 'footer.php'; ?>

</body>
</html>