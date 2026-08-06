<?php

require_once "config/conexion.php";

require_once "controllers/ProductoController.php";

$producto = new ProductoController($conexion);

$categorias = $producto->categorias();

include "views/admin/productos.php";