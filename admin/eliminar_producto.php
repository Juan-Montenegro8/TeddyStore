<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../controllers/ProductoController.php";

if (isset($_GET["id"])) {

    $producto = new ProductoController($conexion);

    $producto->eliminar($_GET["id"]);

}

header("Location: productos.php");