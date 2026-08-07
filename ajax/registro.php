<?php

session_start();

require_once "../config/conexion.php";
require_once "../controllers/UsuarioController.php";

header("Content-Type: application/json");

$usuarioController = new UsuarioController($conexion);

$datos = [

    "nombre" => trim($_POST["nombre"]),

    "email" => trim($_POST["email"]),

    "password" => $_POST["password"]

];

$usuario = $usuarioController->login($datos["email"]);

if ($usuario) {

    echo json_encode([

        "ok" => false,

        "mensaje" => "El correo ya existe."

    ]);

    exit;

}

$usuarioController->registrar($datos);

echo json_encode([

    "ok" => true,

    "mensaje" => "Usuario registrado correctamente."

]);