<?php

session_start();

if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");

    exit;

}

require_once "config/conexion.php";
require_once "controllers/UsuarioController.php";

$usuarioController = new UsuarioController($conexion);

$usuario = $usuarioController->obtenerPorId(

    $_SESSION["usuario"]["id"]

);

include "views/perfil.php";