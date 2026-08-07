<?php

require_once "../config/conexion.php";
require_once "../controllers/ProductoController.php";

header("Content-Type: application/json");

$productoController = new ProductoController($conexion);

$id = $_GET["id"] ?? 0;

$producto = $productoController->obtenerPorId($id);

$relacionados = $productoController->relacionados(
    $producto["categoria_id"],
    $producto["id"]
);

echo json_encode([
    "producto" => $producto,
    "relacionados" => $relacionados
]);