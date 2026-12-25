<?php
declare(strict_types=1);

require_once __DIR__ . '/../components/catalogo.php';

$usuario = $_SESSION['usuario'] ?? null;
$aviso = aviso_actual();
$documentos = [];
$errorCarga = null;
try {
    $documentos = DocumentoController::listar();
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
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
    <script src="<?= escapar(url_recurso('presentation/js/prestamos.js')) ?>" defer></script>
</head>
<body class="catalog-page">
    <header class="brand-nav">
        <a class="brand" href="<?= escapar(url('dashboard')) ?>">
            <img src="<?= escapar(url_recurso('presentation/assets/logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('dashboard')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <a href="<?= escapar(url('ejemplares')) ?>" aria-current="page">Ejemplares</a>
            <?php if ($usuario): ?><a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a><?php endif; ?>
        </nav>
    </header>
    <main class="catalog-content">
        <?php if ($aviso): ?><p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status"><?= escapar($aviso['texto'] ?? '') ?></p><?php endif; ?>
        <section class="page-heading">
            <p class="eyebrow">DISPONIBILIDAD</p>
            <h1>Ejemplares</h1>
            <p>Consulta las copias disponibles en la biblioteca.</p>
        </section>
        <?php if ($errorCarga !== null): ?>
            <p class="empty-state" role="status"><?= escapar($errorCarga) ?></p>
        <?php else: ?>
            <?php pintar_documentos($documentos); ?>
        <?php endif; ?>
    </main>
</body>
</html>
