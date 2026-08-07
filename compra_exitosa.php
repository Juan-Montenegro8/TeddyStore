<?php

session_start();

if (!isset($_SESSION["usuario"])) {

    header("Location: login.php");

    exit;

}

if (!isset($_SESSION["ultimo_pedido"])) {

    header("Location: index.php");

    exit;

}

$pedido = $_SESSION["ultimo_pedido"];

unset($_SESSION["ultimo_pedido"]);

include "views/compra_exitosa.php";