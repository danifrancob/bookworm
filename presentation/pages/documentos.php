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
    $errorCarga = 'No se pudo cargar el catálogo. Inténtalo más tarde.';
    error_log($error->getMessage());
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Catálogo · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
    <script src="<?= escapar(url_recurso('presentation/js/app.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentation/js/documentos.js')) ?>" defer></script>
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
            <a href="<?= escapar(url('documentos')) ?>" aria-current="page">Catálogo</a>
            <?php if ($usuario): ?>
                <a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a>
                <a href="<?= escapar(url('usuarios')) ?>">Mi perfil</a>
                <form method="post" action="<?= escapar(url('logout')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                    <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                    <button class="text-link" type="submit">Salir</button>
                </form>
            <?php else: ?>
                <a href="<?= escapar(url('login')) ?>">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="catalog-content">
        <?php if ($aviso): ?>
            <p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <section class="page-heading">
            <p class="eyebrow">ESTANTERÍA DIGITAL</p>
            <h1>Catálogo</h1>
            <p>Encuentra tu próxima historia.</p>
            <label class="search-box" for="buscar-documentos">
                <span>Buscar por título o autor</span>
                <input id="buscar-documentos" type="search" data-buscar-documentos>
            </label>
        </section>

        <?php if ($errorCarga !== null): ?>
            <p class="empty-state" role="status"><?= escapar($errorCarga) ?></p>
        <?php else: ?>
            <?php pintar_documentos($documentos); ?>
        <?php endif; ?>
    </main>
</body>
</html>
