<?php
$usuario = $_SESSION['usuario'] ?? null;
$aviso = aviso_actual();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar sesión · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/aplicacion.js')) ?>" defer></script>
</head>
<body class="pagina-autenticacion">
    <img class="fondo-autenticacion" src="<?= escapar(url_recurso('presentacion/assets/fondos/biblioteca-inicio-sesion.png')) ?>" alt="">

    <main class="panel-autenticacion">
        <a class="logotipo-autenticacion" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logotipos/logotipo-bookworm-pluma-marron.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>

        <?php if ($aviso): ?>
            <p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <h1>Iniciar sesión</h1>
        <p>Entra para consultar tus préstamos y lecturas.</p>

        <form method="post" action="<?= escapar(url('inicio_sesion')) ?>" data-validar-correo>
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
            <div class="campo-contrasena">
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

            <button class="boton boton-marron boton-completo" type="submit">Iniciar sesión</button>
        </form>

        <p>¿Aún no tienes cuenta? <a href="<?= escapar(url('registro')) ?>">Regístrate</a></p>
        <a class="enlace-volver" href="<?= escapar(url('inicio')) ?>">← Volver al inicio</a>
    </main>
</body>
</html>
