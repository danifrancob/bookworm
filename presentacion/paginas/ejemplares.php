<?php
require_once __DIR__ . '/../componentes/catalogo.php';

$usuario = $_SESSION['usuario'] ?? null;
$aviso = aviso_actual();
$documentos = [];
$errorCarga = null;
try {
    $documentos = ControladorDocumento::listar();
} catch (Throwable $error) {
    $errorCarga = 'No se pudieron cargar los ejemplares.';
    error_log($error->getMessage());
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ejemplares · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/prestamos.js')) ?>" defer></script>
</head>
<body class="pagina-catalogo">
    <header class="navegacion-marca">
        <a class="marca" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logotipos/logotipo-bookworm-pluma-marron.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('inicio')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <a href="<?= escapar(url('ejemplares')) ?>" aria-current="page">Ejemplares</a>
            <?php if ($usuario): ?><a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a><?php endif; ?>
        </nav>
    </header>
    <main class="contenido-catalogo">
        <?php if ($aviso): ?><p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status"><?= escapar($aviso['texto'] ?? '') ?></p><?php endif; ?>
        <section class="encabezado-pagina">
            <p class="texto-antetitulo">DISPONIBILIDAD</p>
            <h1>Ejemplares</h1>
            <p>Consulta las copias disponibles en la biblioteca.</p>
        </section>
        <?php if ($errorCarga !== null): ?>
            <p class="estado-vacio" role="status"><?= escapar($errorCarga) ?></p>
        <?php else: ?>
            <?php pintar_documentos($documentos); ?>
        <?php endif; ?>
    </main>
</body>
</html>
