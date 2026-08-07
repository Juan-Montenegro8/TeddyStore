<?php

session_start();

if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");

    exit;

}

if (empty($_SESSION["carrito"])) {

    header("Location: carrito.php");

    exit;

}

require_once "config/conexion.php";
require_once "controllers/ProductoController.php";

$departamentos = [];

$sql = "SELECT id, nombre
        FROM departamentos
        ORDER BY nombre ASC";

$stmt = $conexion->query($sql);

$departamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

$productoController = new ProductoController($conexion);

$productos = [];

$total = 0;

foreach ($_SESSION["carrito"] as $id => $cantidad) {

    $producto = $productoController->obtenerPorId($id);

    if ($producto) {

        $producto["cantidad"] = $cantidad;

        $producto["subtotal"] = $producto["precio"] * $cantidad;

        $total += $producto["subtotal"];

        $productos[] = $producto;

    }

}

$envio = 12000;

$totalPagar = $total + $envio;

include "views/checkout.php";