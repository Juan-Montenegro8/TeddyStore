<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../controllers/ProductoController.php";

$productoController = new ProductoController($conexion);

$categorias = $productoController->categorias();

$producto = $productoController->buscarPorId($_GET["id"]);

include __DIR__ . "/../views/admin/editar_producto.php";