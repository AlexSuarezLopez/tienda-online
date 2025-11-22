<?php
use config\Config;
use services\ProductosService;

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/config/Config.php';
require_once __DIR__ . '/services/ProductosService.php';
require_once __DIR__ . '/models/Producto.php';

$config = Config::getInstance();
$productosService = new ProductosService($config->db);

// Solo aceptar POST con archivo
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_FILES['imagen']) || !isset($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = intval($_POST['id']);
$producto = $productosService->findById($id);

if (!$producto) {
    header('Location: index.php');
    exit;
}

// Validación de la imagen
$allowedMimeTypes = ['image/jpeg', 'image/png', 'image/webp'];
$allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];

$file = $_FILES['imagen'];
$fileMime = mime_content_type($file['tmp_name']);
$fileExt = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (!in_array($fileMime, $allowedMimeTypes) || !in_array($fileExt, $allowedExtensions)) {
    header('Location: index.php');
    exit;
}

// Generar nombre único usando UUID del producto
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

$newFileName = $producto->uuid . '.' . $fileExt;
$destination = $uploadDir . $newFileName;


$existingFiles = glob($uploadDir . $producto->uuid . '.*');

foreach ($existingFiles as $oldFile) {
    if ($oldFile !== $destination && is_file($oldFile)) {
        unlink($oldFile);
    }
}


// Mover archivo
if (!move_uploaded_file($file['tmp_name'], $destination)) {
    header('Location: index.php');
    exit;
}

if (!empty($producto->imagen) && file_exists(__DIR__ . '/' . $producto->imagen) && $producto->imagen !== 'uploads/' . $newFileName) {
    unlink(__DIR__ . '/' . $producto->imagen);
}

// Actualizar ruta en base de datos (puede ser relativa o absoluta)
$producto->imagen = 'uploads/' . $newFileName;
$productosService->update($producto);

// Redirigir de vuelta al formulario de actualización de imagen
header("Location: update_image.php?id={$producto->id}");
exit;
