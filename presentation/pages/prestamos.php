<?php
declare(strict_types=1);

UsuarioController::exigirSesion();

$usuario = $_SESSION['usuario'];
$aviso = aviso_actual();
$prestamos = [];
$errorCarga = null;

try {
    $prestamos = PrestamoController::listarDeUsuarioActual();
} catch (Throwable $error) {
    $errorCarga = 'No se pudieron cargar tus préstamos.';
    error_log($error->getMessage());
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mis préstamos · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
    <script src="<?= escapar(url_recurso('presentation/js/app.js')) ?>" defer></script>
</head>
<body class="loans-page">
    <img class="loans-background" src="<?= escapar(url_recurso('presentation/assets/backgrounds/library-reading-room.jpg')) ?>" alt="">

    <header class="brand-nav">
        <a class="brand" href="<?= escapar(url('dashboard')) ?>">
            <img src="<?= escapar(url_recurso('presentation/assets/logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('dashboard')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <a href="<?= escapar(url('prestamos')) ?>" aria-current="page">Mis préstamos</a>
            <a href="<?= escapar(url('usuarios')) ?>">Mi perfil</a>
            <form method="post" action="<?= escapar(url('logout')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                <button class="text-link" type="submit">Salir</button>
            </form>
        </nav>
    </header>

    <main class="loans-content">
        <?php if ($aviso): ?>
            <p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <h1>Mis préstamos</h1>
        <p class="loans-subtitle">Tus lecturas actuales, siempre a mano.</p>

        <?php if ($errorCarga !== null): ?>
            <p class="empty-state" role="status"><?= escapar($errorCarga) ?></p>
        <?php elseif ($prestamos === []): ?>
            <p class="empty-state">Todavía no tienes préstamos registrados.</p>
        <?php else: ?>
            <div class="loan-list">
                <?php foreach ($prestamos as $prestamo): ?>
                    <?php $titulo = $prestamo->titulo ?? 'Documento'; ?>
                    <article class="loan-card">
                        <div>
                            <h2><?= escapar($titulo) ?></h2>
                            <p>Fecha del préstamo: <?= escapar($prestamo->fechaPrestamo) ?></p>
                            <p>Fecha de devolución: <?= escapar($prestamo->fechaDevolucion ?? '—') ?></p>
                        </div>
                        <span class="loan-status">
                            <?= escapar($prestamo->estado) ?>
                        </span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
