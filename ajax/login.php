<?php

session_start();

header("Content-Type: application/json");

require_once "../config/conexion.php";
require_once "../controllers/UsuarioController.php";

try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "Método no permitido."
        ]);

        exit;
    }

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "Debe ingresar correo y contraseña."
        ]);

        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        echo json_encode([
            "ok" => false,
            "mensaje" => "El correo electrónico no es válido."
        ]);

        exit;
    }

    $usuarioController = new UsuarioController($conexion);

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

    /*
     * Regeneramos el ID de sesión después
     * de autenticar correctamente al usuario.
     */
    session_regenerate_id(true);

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

} catch (Exception $e) {

    echo json_encode([

        "ok" => false,

        "mensaje" => "No fue posible iniciar sesión."

    ]);

}