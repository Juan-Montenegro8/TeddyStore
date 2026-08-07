<?php

require_once __DIR__ . "/../config/conexion.php";
require_once __DIR__ . "/../controllers/ProductoController.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $imagen = $_POST["imagen_actual"];

    if (isset($_FILES["imagen"]) && $_FILES["imagen"]["error"] == 0) {

        if (!empty($_POST["imagen_actual"])) {

            $ruta = __DIR__ . "/../uploads/productos/" . $_POST["imagen_actual"];

            if (file_exists($ruta)) {

                unlink($ruta);

            }

        }

        $extension = pathinfo($_FILES["imagen"]["name"], PATHINFO_EXTENSION);

        $imagen = uniqid() . "." . $extension;

        move_uploaded_file(

            $_FILES["imagen"]["tmp_name"],

            __DIR__ . "/../uploads/productos/" . $imagen

        );

    }

    $datos = [

        "id" => $_POST["id"],
        "categoria" => $_POST["categoria"],
        "nombre" => $_POST["nombre"],
        "descripcion" => $_POST["descripcion"],
        "precio" => $_POST["precio"],
        "stock" => $_POST["stock"],
        "imagen" => $imagen

    ];

    $producto = new ProductoController($conexion);

    $producto->actualizar($datos);

    header("Location: productos.php");

}