<?php

session_start();

header("Content-Type: application/json");

require_once "../vendor/autoload.php";
require_once "../config/conexion.php";
require_once "../controllers/UsuarioController.php";

const GOOGLE_CLIENT_ID =
    "1050924815096-d3g21r0dfg9k6lg6dq5aot7fscc316uo.apps.googleusercontent.com";

try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "Método no permitido."
        ]);

        exit;
    }

    $credential = $_POST["credential"] ?? "";

    if ($credential === "") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "No se recibió la credencial de Google."
        ]);

        exit;
    }

    $client = new Google_Client([
        "client_id" => GOOGLE_CLIENT_ID
    ]);

    $payload = $client->verifyIdToken($credential);

    if (!$payload) {

        echo json_encode([
            "ok" => false,
            "mensaje" => "La credencial de Google no es válida."
        ]);

        exit;
    }

    $googleId = $payload["sub"] ?? "";
    $email = $payload["email"] ?? "";
    $nombre = $payload["name"] ?? "";

    if ($googleId === "" || $email === "" || $nombre === "") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "Google no proporcionó los datos necesarios."
        ]);

        exit;
    }

    $usuarioController =
        new UsuarioController($conexion);


    /*
     * 1. Primero buscamos por google_id
     */

    $usuario =
        $usuarioController->obtenerPorGoogleId($googleId);


    /*
     * 2. Si todavía no existe,
     *    buscamos por correo.
     */

    if (!$usuario) {

        $usuario =
            $usuarioController->login($email);


        /*
         * Si ya tenía una cuenta normal
         * con ese correo, la vinculamos
         * con Google.
         */

        if ($usuario) {

            $sql = "UPDATE usuarios
                    SET google_id=?
                    WHERE id=?";

            $consulta =
                $conexion->prepare($sql);

            $consulta->execute([
                $googleId,
                $usuario["id"]
            ]);

        }

    }


    /*
     * 3. Si definitivamente no existe,
     *    creamos la cuenta.
     */

    if (!$usuario) {

        $passwordAleatoria =
            password_hash(
                bin2hex(random_bytes(32)),
                PASSWORD_DEFAULT
            );

        $datos = [

            "nombre" => $nombre,

            "email" => $email,

            "google_id" => $googleId,

            "password" => $passwordAleatoria

        ];

        $usuarioController->registrarGoogle($datos);

        $usuario =
            $usuarioController->login($email);

    }


    /*
     * 4. Regeneramos la sesión.
     */

    session_regenerate_id(true);


    /*
     * 5. Guardamos el usuario exactamente
     *    con la misma estructura que el login normal.
     */

    $_SESSION["usuario"] = [

        "id" => $usuario["id"],

        "nombre" => $usuario["nombre"],

        "email" => $usuario["email"],

        "rol" => $usuario["rol"]

    ];


    echo json_encode([

        "ok" => true,

        "mensaje" =>
            "Bienvenido " . $usuario["nombre"]

    ]);

} catch (Exception $e) {

    echo json_encode([

        "ok" => false,

        "mensaje" =>
            "No fue posible iniciar sesión con Google."

    ]);

}