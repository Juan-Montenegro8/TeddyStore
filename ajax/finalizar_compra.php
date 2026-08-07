<?php

session_start();

header("Content-Type: application/json");

require_once "../config/conexion.php";
require_once "../controllers/PedidoController.php";
require_once "../controllers/ProductoController.php";

if (!isset($_SESSION["usuario"])) {

    echo json_encode([

        "ok" => false,

        "mensaje" => "Debe iniciar sesión."

    ]);

    exit;

}

if (empty($_SESSION["carrito"])) {

    echo json_encode([

        "ok" => false,

        "mensaje" => "El carrito está vacío."

    ]);

    exit;

}

$pedidoController = new PedidoController($conexion);

$productoController = new ProductoController($conexion);

try {

    $conexion->beginTransaction();

    $total = 0;

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        $producto = $productoController->obtenerPorId($id);

        if (!$producto) {

            throw new Exception("Producto no encontrado.");

        }

        $total += $producto["precio"] * $cantidad;

    }

    $pedido =

        $pedidoController->crear(

            $_SESSION["usuario"]["id"],

            $total

        );

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        $producto = $productoController->obtenerPorId($id);

        if (!$producto) {

            throw new Exception("Producto no encontrado.");

        }

        if ($producto["stock"] < $cantidad) {

            throw new Exception(

                "No hay stock suficiente de " . $producto["nombre"]

            );

        }

        $productoController->descontarStock(

            $id,

            $cantidad

        );

        $pedidoController->detalle(

            $pedido,

            $id,

            $cantidad,

            $producto["precio"]

        );

    }

    $conexion->commit();

    $_SESSION["ultimo_pedido"] = $pedido;

    $_SESSION["carrito"] = [];

    echo json_encode([

        "ok" => true,

        "mensaje" => "Pedido realizado correctamente."

    ]);

} catch (Exception $e) {

    $conexion->rollBack();

    echo json_encode([

        "ok" => false,

        "mensaje" => $e->getMessage()

    ]);

}