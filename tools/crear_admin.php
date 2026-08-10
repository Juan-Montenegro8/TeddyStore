<?php

require_once __DIR__ . "/../config/conexion.php";

echo "=== CREAR ADMINISTRADOR ===" . PHP_EOL;

echo "Nombre: ";
$nombre = trim(fgets(STDIN));

echo "Correo: ";
$email = trim(fgets(STDIN));

echo "Contraseña: ";
$password = trim(fgets(STDIN));

if ($nombre === "" || $email === "" || $password === "") {

    exit("Todos los campos son obligatorios." . PHP_EOL);

}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

    exit("El correo no es válido." . PHP_EOL);

}

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$sql = "INSERT INTO usuarios
        (nombre, email, password, rol)
        VALUES
        (:nombre, :email, :password, 'admin')";

$stmt = $conexion->prepare($sql);

$stmt->execute([

    ":nombre" => $nombre,

    ":email" => $email,

    ":password" => $passwordHash

]);

echo PHP_EOL;
echo "Administrador creado correctamente." . PHP_EOL;
echo "Correo: " . $email . PHP_EOL;
echo "Rol: admin" . PHP_EOL;