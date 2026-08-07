<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../controllers/ProductoController.php";

$producto = new ProductoController($conexion);

$productos = $producto->listarAdmin();

include "../views/admin/listar_productos.php";