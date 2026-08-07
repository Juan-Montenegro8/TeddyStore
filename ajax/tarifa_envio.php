<?php

require_once "../config/conexion.php";

header("Content-Type: application/json");

$municipioId = $_GET["municipio_id"] ?? null;

if (!$municipioId) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Municipio no especificado."
    ]);

    exit;

}

try {

    $sql = "SELECT precio
            FROM tarifas_envio
            WHERE municipio_id = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([$municipioId]);

    $tarifa = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$tarifa) {

        echo json_encode([
            "ok" => false,
            "mensaje" => "No hay tarifa de envío configurada para este municipio."
        ]);

        exit;

    }

    echo json_encode([
        "ok" => true,
        "precio" => (float) $tarifa["precio"]
    ]);

} catch (PDOException $e) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error consultando la tarifa de envío."
    ]);

}