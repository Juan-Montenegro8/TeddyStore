<?php

session_start();

header("Content-Type: application/json");

if (!isset($_SESSION["usuario"])) {

    echo json_encode([
        "ok" => false
    ]);

    exit;

}

require_once "../config/conexion.php";
require_once "../controllers/UsuarioController.php";

$usuarioController = new UsuarioController($conexion);

$datos = [

    "id" => $_SESSION["usuario"]["id"],
    "nombre" => trim($_POST["nombre"]),
    "telefono" => trim($_POST["telefono"]),
    "ciudad" => trim($_POST["ciudad"]),
    "direccion" => trim($_POST["direccion"])

];

$usuarioController->actualizarPerfil($datos);

$_SESSION["usuario"]["nombre"] = $datos["nombre"];

echo json_encode([

    "ok" => true,
    "mensaje" => "Perfil actualizado correctamente."

]);