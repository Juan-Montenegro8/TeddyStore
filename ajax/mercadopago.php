<?php

session_start();

header("Content-Type: application/json");

use MercadoPago\Client\Order\OrderClient;
use MercadoPago\Client\Common\RequestOptions;
use MercadoPago\Exceptions\MPApiException;

require_once "../config/conexion.php";
require_once "../config/mercadopago.php";
require_once "../controllers/ProductoController.php";
require_once "../controllers/PedidoController.php";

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

    $municipioId = (int) ($_POST["municipio_id"] ?? 0);

    if ($municipioId <= 0) {

        throw new Exception(
            "Debe seleccionar un municipio."
        );

    }

    $sql = "SELECT precio
        FROM tarifas_envio
        WHERE municipio_id = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([$municipioId]);

    $tarifa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tarifa) {

        throw new Exception(
            "No existe una tarifa de envío para el municipio seleccionado."
        );

    }

    $envio = (float) $tarifa["precio"];

    $subtotal = 0;

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        $producto = $productoController->obtenerPorId($id);

        if (!$producto) {
            throw new Exception("Producto no encontrado.");
        }

        $subtotal += $producto["precio"] * $cantidad;
    }

    $total = $subtotal + $envio;

    $departamentoId = (int) ($_POST["departamento_id"] ?? 0);
    $municipioId = (int) ($_POST["municipio_id"] ?? 0);

    $nombre = trim($_POST["nombre"] ?? "");
    $celular = trim($_POST["telefono"] ?? "");
    $barrio = trim($_POST["barrio"] ?? "");
    $direccion = trim($_POST["direccion"] ?? "");
    $observaciones = trim($_POST["observaciones"] ?? "");

    if (
        $departamentoId <= 0 ||
        $municipioId <= 0 ||
        $nombre === "" ||
        $celular === "" ||
        $direccion === ""
    ) {
        throw new Exception(
            "Debe completar todos los datos de envío."
        );
    }

    $pedidoController = new PedidoController($conexion);

    $pedido = $pedidoController->crear([

        "usuario_id" => $_SESSION["usuario"]["id"],

        "nombre_completo" => $nombre,

        "correo" => $_SESSION["usuario"]["email"],

        "celular" => $celular,

        "departamento_id" => $departamentoId,

        "municipio_id" => $municipioId,

        "barrio" => $barrio,

        "direccion" => $direccion,

        "observaciones" => $observaciones,

        "subtotal" => $subtotal,

        "envio" => $envio,

        "total" => $total,

        "mercadopago_payment_id" => null

    ]);

    foreach ($_SESSION["carrito"] as $id => $cantidad) {

        $producto = $productoController->obtenerPorId($id);

        if (!$producto) {
            throw new Exception(
                "Producto no encontrado."
            );
        }

        $pedidoController->detalle(
            $pedido,
            $id,
            $cantidad,
            $producto["precio"]
        );
    }

    $client = new MercadoPago\Client\Preference\PreferenceClient();

    $preference = $client->create([

        "external_reference" => (string) $pedido,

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