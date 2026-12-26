<?php

require_once __DIR__ . '/../persistencia/configuracion/ConexionBD.php';

$opciones = [
    'nueva' => __DIR__ . '/../_database/sql/esquema.sql',
    'migrar' => __DIR__ . '/../_database/sql/migracion_autenticacion_local.sql',
];
$opcion = $argv[1] ?? '';

if (!isset($opciones[$opcion])) {
    fwrite(STDERR, "Uso: php guiones/configurar_bd.php nueva|migrar\n");
    exit(2);
}

try {
    $conexion = ConexionBD::conexionBaseDatos();
    $sql = file_get_contents($opciones[$opcion]);
    if ($sql === false) {
        throw new RuntimeException('No se pudo leer el archivo SQL.');
    }

    $conexion->beginTransaction();
    $conexion->exec($sql);
    $conexion->commit();

    echo $opcion === 'nueva'
        ? "Esquema creado correctamente.\n"
        : "Migración aplicada correctamente.\n";
} catch (Throwable $error) {
    if (isset($conexion) && $conexion->inTransaction()) {
        $conexion->rollBack();
    }
    fwrite(STDERR, 'No se pudo configurar la base de datos: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
