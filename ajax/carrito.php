<?php

session_start();

require_once "../config/conexion.php";
require_once "../controllers/ProductoController.php";

$productoController = new ProductoController($conexion);

header("Content-Type: application/json");

if (!isset($_SESSION["carrito"])) {

    $_SESSION["carrito"] = [];

}

$accion = $_POST["accion"] ?? "";

switch ($accion) {

    case "agregar":

        $id = $_POST["id"];

        $cantidad = $_POST["cantidad"] ?? 1;

        if (isset($_SESSION["carrito"][$id])) {

            $_SESSION["carrito"][$id] += $cantidad;

        } else {

            $_SESSION["carrito"][$id] = $cantidad;

        }

        echo json_encode([

            "ok" => true,

            "cantidad" => array_sum($_SESSION["carrito"]),

            "mensaje" => "Producto agregado al carrito"

        ]);

        break;

    case "sumar":

        $id = $_POST["id"];

        if (isset($_SESSION["carrito"][$id])) {

            $_SESSION["carrito"][$id]++;

        }

        echo json_encode([
            "ok" => true,
            "cantidad" => array_sum($_SESSION["carrito"])
        ]);

        break;

    case "restar":

        $id = $_POST["id"];

        if (isset($_SESSION["carrito"][$id])) {

            $_SESSION["carrito"][$id]--;

            if ($_SESSION["carrito"][$id] <= 0) {

                unset($_SESSION["carrito"][$id]);

            }

        }

        echo json_encode([
            "ok" => true,
            "cantidad" => array_sum($_SESSION["carrito"])
        ]);
        break;

    case "eliminar":

        $id = $_POST["id"];

        unset($_SESSION["carrito"][$id]);

        echo json_encode([
            "ok" => true,
            "cantidad" => array_sum($_SESSION["carrito"])
        ]);

        break;

    case "listar":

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

        echo json_encode([

            "productos" => $productos,

            "total" => $total,

            "cantidad" => array_sum($_SESSION["carrito"])

        ]);

        break;

}