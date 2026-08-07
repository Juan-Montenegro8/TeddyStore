<?php

require_once "../config/conexion.php";

header("Content-Type: application/json");

$departamentoId = $_GET["departamento_id"] ?? null;

if (!$departamentoId) {

    echo json_encode([]);

    exit;

}

try {

    $sql = "SELECT id, nombre
            FROM municipios
            WHERE departamento_id = ?
            ORDER BY nombre ASC";

    $stmt = $conexion->prepare($sql);

    $stmt->execute([$departamentoId]);

    $municipios = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($municipios);

} catch (PDOException $e) {

    echo json_encode([
        "ok" => false,
        "mensaje" => "Error consultando municipios."
    ]);

}