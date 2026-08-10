<?php

session_start();

header("Content-Type: application/json");

require_once "../config/conexion.php";
require_once "../controllers/UsuarioController.php";
require_once "../vendor/autoload.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;


try {

    if ($_SERVER["REQUEST_METHOD"] !== "POST") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "Método no permitido."
        ]);

        exit;
    }


    $email = trim($_POST["email"] ?? "");


    if ($email === "") {

        echo json_encode([
            "ok" => false,
            "mensaje" => "Debe ingresar un correo electrónico."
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


    $usuarioController =
        new UsuarioController($conexion);


    $usuario =
        $usuarioController->buscarPorEmail($email);


    /*
     * Por seguridad no revelamos si el correo
     * existe o no en nuestra base de datos.
     */

    if (!$usuario) {

        echo json_encode([
            "ok" => true,
            "mensaje" =>
                "Si el correo está registrado, recibirás un enlace para recuperar tu contraseña."
        ]);

        exit;
    }


    /*
     * Invalidamos tokens anteriores
     */

    $usuarioController->invalidarTokensRecuperacion(
        $usuario["id"]
    );


    /*
     * Generamos un token seguro
     */

    $token = bin2hex(
        random_bytes(32)
    );


    /*
     * Guardamos el hash del token.
     * El token original solamente viaja
     * en el enlace del correo.
     */

    $tokenHash = hash(
        "sha256",
        $token
    );


    /*
     * El enlace tendrá una duración de 1 hora.
     */

    $expira = date(
        "Y-m-d H:i:s",
        time() + 3600
    );


    $usuarioController->crearTokenRecuperacion(
        $usuario["id"],
        $tokenHash,
        $expira
    );


    /*
     * IMPORTANTE:
     * Para que el usuario pueda abrir el enlace
     * desde otro dispositivo, aquí debemos usar
     * la URL pública de ngrok.
     */

    $url =
        "http://localhost/peluches/cambiar_password.php?token="
        . urlencode($token);


    /*
     * PHPMailer
     */

    $mail = new PHPMailer(true);

    $mail->isSMTP();

    $mail->Host = "smtp.gmail.com";

    $mail->SMTPAuth = true;

    $mail->Username = "jj.monte2002@gmail.com";

    $mail->Password = "uwgr yzhy wpxw xbbz";

    $mail->SMTPSecure =
        PHPMailer::ENCRYPTION_STARTTLS;

    $mail->Port = 587;


    $mail->CharSet = "UTF-8";


    $mail->setFrom(
        "jj.monte2002@gmail.com",
        "TeddyStore"
    );

    $mail->addAddress(
        $usuario["email"],
        $usuario["nombre"]
    );


    $mail->isHTML(true);

    $mail->Subject =
        "Recuperación de contraseña - TeddyStore";


    $mail->Body = "

        <h2>Hola {$usuario["nombre"]} 🧸</h2>

        <p>
            Recibimos una solicitud para cambiar
            la contraseña de tu cuenta de TeddyStore.
        </p>

        <p>
            Haz clic en el siguiente botón:
        </p>

        <p>
            <a
                href='{$url}'
                style='
                    display:inline-block;
                    padding:12px 20px;
                    background:#e85d75;
                    color:white;
                    text-decoration:none;
                    border-radius:6px;
                '>
                Cambiar contraseña
            </a>
        </p>

        <p>
            Este enlace será válido durante
            <strong>1 hora</strong>.
        </p>

        <p>
            Si tú no solicitaste este cambio,
            puedes ignorar este mensaje.
        </p>

        <hr>

        <p>
            TeddyStore 🧸
        </p>
    ";


    $mail->AltBody =
        "Para cambiar tu contraseña visita: " . $url;


    $mail->send();


    echo json_encode([

        "ok" => true,

        "mensaje" =>
            "Si el correo está registrado, recibirás un enlace para recuperar tu contraseña."

    ]);


} catch (Exception $e) {

    error_log(
        "Error recuperación contraseña: "
        . $e->getMessage()
    );


    echo json_encode([

        "ok" => false,

        "mensaje" =>
            "No fue posible enviar el correo de recuperación."

    ]);
}