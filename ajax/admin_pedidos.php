<?php

require_once "../config/conexion.php";
require_once "../controllers/PedidoController.php";

header("Content-Type: application/json");

$pedidoController = new PedidoController($conexion);

echo json_encode(

    $pedidoController->listarTodos()

);