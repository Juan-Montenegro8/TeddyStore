<?php

require_once "config/conexion.php";
require_once "controllers/ProductoController.php";

$productoController = new ProductoController($conexion);

if (isset($_GET["buscar"]) && $_GET["buscar"] != "") {

    $productos = $productoController->buscar($_GET["buscar"]);

} else {

    $productos = $productoController->listar();

}

include "views/home.php";