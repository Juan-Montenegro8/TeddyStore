<?php

session_start();

if (!isset($_SESSION["usuario"])) {

    header("Location: ../login.php");

    exit;

}

include "../views/admin/pedidos.php";