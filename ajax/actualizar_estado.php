<?php

header("Content-Type: application/json");

require_once "../config/conexion.php";
require_once "../controllers/PedidoController.php";

$pedidoController = new PedidoController($conexion);

$pedidoController->actualizarEstado(

    $_POST["id"],

    $_POST["estado"]

);

echo json_encode([

    "ok" => true

]);