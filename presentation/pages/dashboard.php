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
    $errorCarga = 'No se pudo cargar el catálogo.';
    error_log($error->getMessage());
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Bookworm, una biblioteca digital comunitaria para compartir historias.">
    <title>Bookworm · Biblioteca comunitaria</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
    <script src="<?= escapar(url_recurso('presentation/js/app.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentation/js/prestamos.js')) ?>" defer></script>
</head>
<body class="home-page">
    <header class="brand-nav">
        <a class="brand" href="<?= escapar(url('dashboard')) ?>">
            <img src="<?= escapar(url_recurso('presentation/assets/logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('dashboard')) ?>" aria-current="page">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <?php if ($usuario): ?>
                <a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a>
                <a href="<?= escapar(url('usuarios')) ?>">Mi perfil</a>
                <form method="post" action="<?= escapar(url('logout')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                    <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                    <button class="text-link" type="submit">Salir</button>
                </form>
            <?php else: ?>
                <a href="<?= escapar(url('login')) ?>">Iniciar sesión</a>
                <a href="<?= escapar(url('registro')) ?>">Crear cuenta</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php if ($aviso): ?>
            <p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <section class="hero">
            <img class="hero-bg" src="<?= escapar(url_recurso('presentation/assets/backgrounds/home-warm-gradient.png')) ?>" alt="">
            <img class="hero-books" src="<?= escapar(url_recurso('presentation/assets/illustrations/hero-bookshelf.png')) ?>" alt="">
            <img class="hero-window" src="<?= escapar(url_recurso('presentation/assets/illustrations/library-window.png')) ?>" alt="">
            <div class="hero-copy">
                <h1>Una biblioteca<br>para compartir<br>historias</h1>
                <p>
                    Bookworm es una biblioteca comunitaria donde puedes descubrir
                    historias y organizar tus lecturas.
                </p>
            <a class="cream-button" href="<?= escapar(url('documentos')) ?>">Explorar biblioteca →</a>
            </div>
        </section>

        <section class="featured-section">
            <div class="section-heading">
                <div>
                    <h2>Libros destacados</h2>
                    <p>Descubre historias disponibles en nuestra comunidad.</p>
                </div>
                <a class="cream-button" href="<?= escapar(url('documentos')) ?>">
                    Ver catálogo →
                </a>
            </div>

            <?php if ($errorCarga !== null): ?>
                <p class="empty-state" role="status"><?= escapar($errorCarga) ?></p>
            <?php else: ?>
                <?php pintar_documentos(array_slice($documentos, 0, 4)); ?>
            <?php endif; ?>
        </section>

        <section class="library-section">
            <img src="<?= escapar(url_recurso('presentation/assets/illustrations/library-shelf.png')) ?>" alt="Estantería de una biblioteca">
            <div>
                <h2>Crea tu biblioteca personal</h2>
                <p>Encuentra una lectura y consulta tus préstamos desde tu cuenta.</p>
                <a class="brown-button" href="<?= escapar(url('prestamos')) ?>">Ver mis préstamos →</a>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <p>© <?= date('Y') ?> Bookworm. Una biblioteca para compartir historias.</p>
    </footer>
</body>
</html>
