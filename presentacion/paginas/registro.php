<?php
$aviso = aviso_actual();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Crear cuenta · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/aplicacion.js')) ?>" defer></script>
</head>
<body class="pagina-autenticacion pagina-registro">
    <img class="fondo-autenticacion" src="<?= escapar(url_recurso('presentacion/assets/fondos/escritorio-lectura-registro.png')) ?>" alt="">

    <main class="panel-autenticacion">
        <a class="logotipo-autenticacion" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logotipos/logotipo-bookworm-pluma-sepia.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>

        <?php if ($aviso): ?>
            <p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <h1>Crear cuenta</h1>
        <p>Únete a la comunidad Bookworm.</p>

        <form method="post" action="<?= escapar(url('registro')) ?>" data-validar-cuenta>
            <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
            <label for="nombre">Nombre</label>
            <input id="nombre" name="nombre" autocomplete="name" minlength="2" maxlength="80" pattern="[A-Za-zÀ-ÿ][A-Za-zÀ-ÿ .’'-]{1,79}" required>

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

            <button class="boton boton-marron boton-completo" type="submit">Crear cuenta</button>
        </form>

        <p>¿Ya tienes una cuenta? <a href="<?= escapar(url('inicio_sesion')) ?>">Inicia sesión</a></p>
        <a class="enlace-volver" href="<?= escapar(url('inicio')) ?>">← Volver al inicio</a>
    </main>
</body>
</html>
