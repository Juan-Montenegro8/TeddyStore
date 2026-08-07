<?php

session_start();

header("Content-Type: application/json");

require_once "../config/conexion.php";
require_once "../controllers/PedidoController.php";

if (!isset($_SESSION["usuario"])) {

    echo json_encode([]);

    exit;

}

$pedidoController = new PedidoController($conexion);

$pedidos = $pedidoController->listarPorUsuario(

    $_SESSION["usuario"]["id"]

);

foreach ($pedidos as &$pedido) {

    $pedido["productos"] =

        $pedidoController->detallePedido(

            $pedido["id"]

        );

}

echo json_encode($pedidos);