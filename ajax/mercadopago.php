<?php

session_start();

header("Content-Type: application/json");

use MercadoPago\Client\Order\OrderClient;
use MercadoPago\Client\Common\RequestOptions;
use MercadoPago\Exceptions\MPApiException;

require_once "../config/conexion.php";
require_once "../config/mercadopago.php";
require_once "../controllers/ProductoController.php";

if (!isset($_SESSION["usuario"])) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Debe iniciar sesión."
    ]);

    exit;
}

if (empty($_SESSION["carrito"])) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "El carrito está vacío."
    ]);

    exit;
}

try {

    $productoController = new ProductoController($conexion);

    $items = [];

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        $producto = $productoController->obtenerPorId($id);

        if (!$producto) {

            throw new Exception(
                "Producto no encontrado."
            );

        }

        if ($producto["stock"] < $cantidad) {

            throw new Exception(
                "No hay stock suficiente de " .
                $producto["nombre"]
            );

        }

        $items[] = [

            "title" => $producto["nombre"],

            "quantity" => (int) $cantidad,

            "unit_price" => (float) $producto["precio"],

            "currency_id" => "COP"

        ];

    }

    $client = new MercadoPago\Client\Preference\PreferenceClient();

    $envio = 12000;

    $preference = $client->create([

        "items" => $items,

        "payer" => [

            "name" => $_SESSION["usuario"]["nombre"],

            "email" => $_SESSION["usuario"]["email"]

        ],

        "shipments" => [
            "cost" => $envio,
            "free_shipping" => false
        ],

        "back_urls" => [

            "success" => $_ENV["APP_URL"] . "/peluches/compra_exitosa.php",

            "failure" => $_ENV["APP_URL"] . "/peluches/carrito.php",

            "pending" => $_ENV["APP_URL"] . "/peluches/carrito.php"

        ],

        "auto_return" => "approved"

    ]);

    echo json_encode([

        "ok" => true,

        "url" => $preference->init_point

    ]);

} catch (MPApiException $e) {

    $respuesta = $e->getApiResponse();

    echo json_encode([
        "ok" => false,
        "mensaje" => "Mercado Pago rechazó la solicitud.",
        "status" => $respuesta->getStatusCode(),
        "detalle" => $respuesta->getContent()
    ]);

    exit;

} catch (Exception $e) {

    echo json_encode([
        "ok" => false,
        "mensaje" => $e->getMessage()
    ]);

    exit;
}