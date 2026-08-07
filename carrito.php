<?php

session_start();

require_once "config/conexion.php";
require_once "controllers/ProductoController.php";

$productoController = new ProductoController($conexion);

$productos = [];

$total = 0;

if (isset($_SESSION["carrito"])) {

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        $producto = $productoController->obtenerPorId($id);

        if ($producto) {

            $producto["cantidad"] = $cantidad;

            $producto["subtotal"] = $cantidad * $producto["precio"];

            $total += $producto["subtotal"];

            $productos[] = $producto;

        }

    }

}

include "views/carrito.php";