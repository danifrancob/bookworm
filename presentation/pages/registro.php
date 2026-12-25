<?php
declare(strict_types=1);

$aviso = aviso_actual();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
</head>
<body class="auth-page signup-page">
    <img class="auth-bg" src="<?= escapar(url_recurso('presentation/assets/backgrounds/signup-reading-desk.png')) ?>" alt="">

    <main class="auth-panel">
        <a class="auth-logo" href="<?= escapar(url('dashboard')) ?>">
            <img src="<?= escapar(url_recurso('presentation/assets/logos/bookworm-quill-mark-sepia.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>

        <?php if ($aviso): ?>
            <p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <h1>Crear cuenta</h1>
        <p>Únete a la comunidad Bookworm.</p>

        <form method="post" action="<?= escapar(url('registro')) ?>">
            <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" autocomplete="name" minlength="2" maxlength="80" required>

            <label for="correo">Correo electrónico</label>
            <input id="correo" name="correo" type="email" autocomplete="email" maxlength="254" required>

            <label for="contrasena">Contraseña</label>
            <input
                id="contrasena"
                name="contrasena"
                type="password"
                autocomplete="new-password"
                minlength="8"
                maxlength="200"
                required
            >

            <button class="button button-brown button-full" type="submit">Crear cuenta</button>
        </form>

        <p>¿Ya tienes una cuenta? <a href="<?= escapar(url('login')) ?>">Inicia sesión</a></p>
        <a class="back-link" href="<?= escapar(url('dashboard')) ?>">← Volver al inicio</a>
    </main>
</body>
</html>
