<?php

require_once "../config/conexion.php";
require_once "../controllers/ProductoController.php";

header("Content-Type: application/json");

$productoController = new ProductoController($conexion);

$texto = $_GET["buscar"] ?? "";

$categoria = $_GET["categoria"] ?? "";

$orden = $_GET["orden"] ?? "nombre";

$pagina = $_GET["pagina"] ?? 1;

$productos = $productoController->buscarPaginado(

    $texto,
    $categoria,
    $orden,
    $pagina

);

$total = $productoController->totalProductos(

    $texto,
    $categoria

);

echo json_encode([

    "productos" => $productos,

    "total" => $total

]);