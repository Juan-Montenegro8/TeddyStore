<?php

session_start();

header("Content-Type: application/json");

require_once "../config/conexion.php";
require_once "../controllers/UsuarioController.php";

$usuarioController = new UsuarioController($conexion);

$email = trim($_POST["email"]);

$password = $_POST["password"];

$usuario = $usuarioController->login($email);

if (!$usuario) {

    echo json_encode([

        "ok" => false,

        "mensaje" => "Correo o contraseña incorrectos."

    ]);

    exit;

}

if (!password_verify($password, $usuario["password"])) {

    echo json_encode([

        "ok" => false,

        "mensaje" => "Correo o contraseña incorrectos."

    ]);

    exit;

}

$_SESSION["usuario"] = [

    "id" => $usuario["id"],

    "nombre" => $usuario["nombre"],

    "email" => $usuario["email"],

    "rol" => $usuario["rol"]

];

echo json_encode([

    "ok" => true,

    "mensaje" => "Bienvenido " . $usuario["nombre"]

]);