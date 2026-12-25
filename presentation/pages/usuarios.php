<?php
declare(strict_types=1);

UsuarioController::exigirSesion();

$aviso = aviso_actual();
$usuarioSesion = $_SESSION['usuario'];
$perfil = [];
$errorCarga = null;

try {
    $perfil = UsuarioService::obtenerPerfil((string) $usuarioSesion['id']);
} catch (Throwable $error) {
    $errorCarga = 'No se pudo cargar el perfil.';
    error_log($error->getMessage());
}

$nombre = $perfil?->nombre ?? 'Usuario';
$correo = $perfil?->correo ?? (string) ($usuarioSesion['correo'] ?? '');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi perfil · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
    <script src="<?= escapar(url_recurso('presentation/js/app.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentation/js/usuarios.js')) ?>" defer></script>
</head>
<body class="profile-page">
    <img class="profile-background" src="<?= escapar(url_recurso('presentation/assets/backgrounds/profile-open-book.jpg')) ?>" alt="">

    <header class="brand-nav">
        <a class="brand" href="<?= escapar(url('dashboard')) ?>">
            <img src="<?= escapar(url_recurso('presentation/assets/logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('dashboard')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a>
            <a href="<?= escapar(url('usuarios')) ?>" aria-current="page">Mi perfil</a>
            <form method="post" action="<?= escapar(url('logout')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                <button class="text-link" type="submit">Salir</button>
            </form>
        </nav>
    </header>

    <main class="profile-content">
        <?php if ($aviso): ?>
            <p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <?php if ($errorCarga !== null): ?>
            <p class="notice error" role="status"><?= escapar($errorCarga) ?></p>
        <?php endif; ?>

        <section class="profile-card">
            <div class="profile-heading">
                <img src="<?= escapar(url_recurso('presentation/assets/da555.png')) ?>" alt="">
                <div>
                    <p class="eyebrow">BOOKWORM</p>
                    <h1>Mi perfil</h1>
                    <p><?= escapar($correo) ?></p>
                </div>
            </div>

            <form method="post" action="<?= escapar(url('usuarios')) ?>">
                <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">

                <label for="nombre">Nombre</label>
                <input
                    id="nombre"
                    name="nombre"
                    value="<?= escapar($nombre) ?>"
                    minlength="2"
                    maxlength="80"
                    required
                >

                <label for="correo">Correo electrónico</label>
                <input id="correo" value="<?= escapar($correo) ?>" disabled>

                <button class="button button-brown" type="submit">Guardar cambios</button>
            </form>
        </section>
    </main>
</body>
</html>
