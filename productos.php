<?php

require_once "config/conexion.php";
require_once "controllers/ProductoController.php";

$productoController = new ProductoController($conexion);

$categorias = $productoController->categorias();

include "views/productos.php";