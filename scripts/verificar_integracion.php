<?php
declare(strict_types=1);

require_once __DIR__ . '/../persistence/config/SupabaseClient.php';
SupabaseClient::cargarEntorno(__DIR__ . '/../.env');

require_once __DIR__ . '/../business/dto/CategoriaDTO.php';
require_once __DIR__ . '/../business/dto/EjemplarDTO.php';
require_once __DIR__ . '/../business/dto/DocumentoDTO.php';
require_once __DIR__ . '/../business/dto/UsuarioDTO.php';
require_once __DIR__ . '/../business/dto/PrestamoDTO.php';
require_once __DIR__ . '/../persistence/dao/CategoriaDAO.php';
require_once __DIR__ . '/../persistence/dao/PrestamoDAO.php';

try {
    $conexion = SupabaseClient::pdo();
    $categorias = (new CategoriaDAO($conexion))->listar();
    echo 'GET categorias: ' . count($categorias) . PHP_EOL;
    foreach ($categorias as $categoria) {
        echo '- ' . $categoria->nombre . PHP_EOL;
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
        $prestamo = (new PrestamoDAO($conexion))->crear($usuarioId, (int) $ejemplarId);
        $conexion->rollBack();
        echo 'crear prestamo: correcto; id verificado=' . $prestamo->id . '; cambios revertidos.' . PHP_EOL;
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
