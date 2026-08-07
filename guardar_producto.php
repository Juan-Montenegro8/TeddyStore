<?php

require_once "config/conexion.php";
require_once "controllers/ProductoController.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre = $_POST["nombre"];
    $descripcion = $_POST["descripcion"];
    $precio = $_POST["precio"];
    $stock = $_POST["stock"];
    $categoria = $_POST["categoria"];

    $imagen = "";

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {

        $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);

        $imagen = uniqid() . "." . $extension;

        move_uploaded_file(
            $_FILES["imagen"]["tmp_name"],
            "uploads/productos/" . $imagen
        );

    }

    $datos = [

        "categoria" => $categoria,
        "nombre" => $nombre,
        "descripcion" => $descripcion,
        "precio" => $precio,
        "stock" => $stock,
        "imagen" => $imagen

    ];

    $producto = new ProductoController($conexion);

    $producto->guardar($datos);

    header("Location: admin_productos.php?ok=1");

}