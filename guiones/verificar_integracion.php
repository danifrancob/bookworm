<?php
require_once __DIR__ . '/../persistencia/configuracion/ConexionBD.php';

require_once __DIR__ . '/../persistencia/dao/DAOCategoria.php';
require_once __DIR__ . '/../persistencia/dao/DAOPrestamo.php';

try {
    $conexion = ConexionBD::conexionBaseDatos();
    $categorias = (new DAOCategoria($conexion))->listar();
    echo 'GET categorias: ' . count($categorias) . PHP_EOL;
    foreach ($categorias as $categoria) {
        echo '- ' . $categoria['nombre'] . PHP_EOL;
    }

    $usuarioId = $conexion->query(
        'SELECT id FROM public.usuarios ORDER BY creado_en LIMIT 1'
    )->fetchColumn();
    $ejemplarId = $conexion->query(
        "SELECT id FROM public.ejemplares WHERE estado = 'disponible' ORDER BY id LIMIT 1"
    )->fetchColumn();
    if (!is_string($usuarioId) || !is_numeric($ejemplarId)) {
        echo 'crear prestamo: omitido; hace falta un usuario y un ejemplar disponible.' . PHP_EOL;
        exit(2);
    }

    $conexion->beginTransaction();
    try {
        $prestamo = (new DAOPrestamo($conexion))->crear($usuarioId, (int) $ejemplarId);
        $conexion->rollBack();
        echo 'crear prestamo: correcto; id verificado=' . $prestamo['id'] . '; cambios revertidos.' . PHP_EOL;
    } catch (Throwable $error) {
        if ($conexion->inTransaction()) {
            $conexion->rollBack();
        }
        throw $error;
    }
} catch (Throwable $error) {
    fwrite(STDERR, 'verificacion fallida: ' . $error->getMessage() . PHP_EOL);
    exit(1);
}
