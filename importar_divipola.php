<?php

require_once "config/conexion.php"; 

$archivo = __DIR__ . "/tools/DIVIPOLA-_Códigos_municipios_20260807.csv";

if (!file_exists($archivo)) {
    die("❌ No se encontró el archivo CSV.");
}

echo "<h2>Importando DIVIPOLA...</h2>";

try {

    $conexion->beginTransaction();

    $handle = fopen($archivo, "r");

    if (!$handle) {
        throw new Exception("No se pudo abrir el CSV.");
    }

    // Primera línea: encabezados
    $encabezados = fgetcsv($handle, 0, ",");

    if (!$encabezados) {
        throw new Exception("El CSV está vacío.");
    }

    echo "<p>Encabezados detectados correctamente.</p>";

    $insertDepartamento = $conexion->prepare("
        INSERT IGNORE INTO departamentos
        (codigo, nombre)
        VALUES (?, ?)
    ");

    $buscarDepartamento = $conexion->prepare("
        SELECT id
        FROM departamentos
        WHERE codigo = ?
    ");

    $insertMunicipio = $conexion->prepare("
        INSERT IGNORE INTO municipios
        (codigo, nombre, departamento_id)
        VALUES (?, ?, ?)
    ");

    $municipiosImportados = 0;
    $departamentosEncontrados = [];

    while (($fila = fgetcsv($handle, 0, ",")) !== false) {

        if (count($fila) < 4) {
            continue;
        }

        $codigoDepartamento = trim($fila[0]);
        $nombreDepartamento = trim($fila[1]);
        $codigoMunicipio = trim($fila[2]);
        $nombreMunicipio = trim($fila[3]);

        if (
            $codigoDepartamento === "" ||
            $nombreDepartamento === "" ||
            $codigoMunicipio === "" ||
            $nombreMunicipio === ""
        ) {
            continue;
        }

        // Guardar departamento
        $insertDepartamento->execute([
            $codigoDepartamento,
            $nombreDepartamento
        ]);

        // Obtener ID interno del departamento
        $buscarDepartamento->execute([
            $codigoDepartamento
        ]);

        $departamento = $buscarDepartamento->fetch(PDO::FETCH_ASSOC);

        if (!$departamento) {
            throw new Exception(
                "No se pudo encontrar el departamento: "
                . $nombreDepartamento
            );
        }

        $departamentoId = $departamento["id"];

        // Guardar municipio
        $insertMunicipio->execute([
            $codigoMunicipio,
            $nombreMunicipio,
            $departamentoId
        ]);

        $municipiosImportados++;

        $departamentosEncontrados[$codigoDepartamento] = true;
    }

    fclose($handle);

    $conexion->commit();

    echo "<hr>";

    echo "<h3>✅ Importación completada</h3>";

    echo "<p>";
    echo "Departamentos encontrados: "
        . count($departamentosEncontrados);
    echo "</p>";

    echo "<p>";
    echo "Registros de municipios procesados: "
        . $municipiosImportados;
    echo "</p>";

} catch (Exception $e) {

    if ($conexion->inTransaction()) {
        $conexion->rollBack();
    }

    echo "<h3>❌ Error</h3>";

    echo "<pre>";
    echo htmlspecialchars($e->getMessage());
    echo "</pre>";
}