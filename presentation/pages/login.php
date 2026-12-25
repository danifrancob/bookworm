<?php
declare(strict_types=1);

$usuario = $_SESSION['usuario'] ?? null;
$aviso = aviso_actual();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
    <script src="<?= escapar(url_recurso('presentation/js/app.js')) ?>" defer></script>
</head>
<body class="auth-page">
    <img class="auth-bg" src="<?= escapar(url_recurso('presentation/assets/backgrounds/login-library.png')) ?>" alt="">

    <main class="auth-panel">
        <a class="auth-logo" href="<?= escapar(url('dashboard')) ?>">
            <img src="<?= escapar(url_recurso('presentation/assets/logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>

        <?php if ($aviso): ?>
            <p class="notice <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <h1>Iniciar sesión</h1>
        <p>Entra para consultar tus préstamos y lecturas.</p>

        <form method="post" action="<?= escapar(url('login')) ?>">
            <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">

            <label for="correo">Correo electrónico</label>
            <input
                id="correo"
                name="correo"
                type="email"
                autocomplete="email"
                maxlength="254"
                required
            >

            <label for="contrasena">Contraseña</label>
            <div class="password-field">
                <input
                    id="contrasena"
                    name="contrasena"
                    type="password"
                    autocomplete="current-password"
                    minlength="8"
                    maxlength="200"
                    required
                >
                <button type="button" data-alternar-clave="contrasena">Mostrar</button>
            </div>

            <button class="button button-brown button-full" type="submit">Iniciar sesión</button>
        </form>

        <p>¿Aún no tienes cuenta? <a href="<?= escapar(url('registro')) ?>">Regístrate</a></p>
        <a class="back-link" href="<?= escapar(url('dashboard')) ?>">← Volver al inicio</a>
    </main>
</body>
</html>
