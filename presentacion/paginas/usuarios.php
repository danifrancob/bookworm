<?php
ControladorUsuario::exigirSesion();

$aviso = aviso_actual();
$usuarioSesion = $_SESSION['usuario'];
$perfil = [];
$errorCarga = null;

try {
    $perfil = ControladorUsuario::obtenerPerfilActual();
} catch (Throwable $error) {
    $errorCarga = 'No se pudo cargar el perfil.';
    error_log($error->getMessage());
}

$nombre = $perfil['nombre'] ?? 'Usuario';
$correo = $perfil['correo'] ?? (string) ($usuarioSesion['correo'] ?? '');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi perfil · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/aplicacion.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentacion/js/usuarios.js')) ?>" defer></script>
</head>
<body class="pagina-perfil">
    <img class="fondo-perfil" src="<?= escapar(url_recurso('presentacion/assets/backgrounds/profile-open-book.jpg')) ?>" alt="">

    <header class="navegacion-marca">
        <a class="marca" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logos/bookworm-quill-mark-brown.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('inicio')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a>
            <a href="<?= escapar(url('usuarios')) ?>" aria-current="page">Mi perfil</a>
            <form method="post" action="<?= escapar(url('cerrar_sesion')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                <button class="enlace-texto" type="submit">Salir</button>
            </form>
        </nav>
    </header>

    <main class="contenido-perfil">
        <?php if ($aviso): ?>
            <p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <?php if ($errorCarga !== null): ?>
            <p class="aviso error" role="status"><?= escapar($errorCarga) ?></p>
        <?php endif; ?>

        <section class="tarjeta-perfil">
            <div class="encabezado-perfil">
                <img src="<?= escapar(url_recurso('presentacion/assets/avatars/reader-profile.png')) ?>" alt="">
                <div>
                    <p class="texto-antetitulo">BOOKWORM</p>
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

                <button class="boton boton-marron" type="submit">Guardar cambios</button>
            </form>
        </section>
    </main>
</body>
</html>
