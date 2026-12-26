<?php
ControladorUsuario::exigirSesion();

$usuario = $_SESSION['usuario'];
$aviso = aviso_actual();
$prestamos = [];
$errorCarga = null;

try {
    $prestamos = ControladorPrestamo::listarDeUsuarioActual();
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
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/aplicacion.js')) ?>" defer></script>
</head>
<body class="pagina-prestamos">
    <img class="fondo-prestamos" src="<?= escapar(url_recurso('presentacion/assets/fondos/sala-lectura-biblioteca.jpg')) ?>" alt="">

    <header class="navegacion-marca">
        <a class="marca" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logotipos/logotipo-bookworm-pluma-marron.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('inicio')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <a href="<?= escapar(url('prestamos')) ?>" aria-current="page">Mis préstamos</a>
            <a href="<?= escapar(url('usuarios')) ?>">Mi perfil</a>
            <form method="post" action="<?= escapar(url('cerrar_sesion')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                <button class="enlace-texto" type="submit">Salir</button>
            </form>
        </nav>
    </header>

    <main class="contenido-prestamos">
        <?php if ($aviso): ?>
            <p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <h1>Mis préstamos</h1>
        <p class="subtitulo-prestamos">Tus lecturas actuales, siempre a mano.</p>

        <?php if ($errorCarga !== null): ?>
            <p class="estado-vacio" role="status"><?= escapar($errorCarga) ?></p>
        <?php elseif ($prestamos === []): ?>
            <p class="estado-vacio">Todavía no tienes préstamos registrados.</p>
        <?php else: ?>
            <div class="lista-prestamos">
                <?php foreach ($prestamos as $prestamo): ?>
                    <?php $titulo = $prestamo['titulo'] ?? 'Documento'; ?>
                    <article class="tarjeta-prestamo">
                        <div>
                            <h2><?= escapar($titulo) ?></h2>
                            <p>Fecha del préstamo: <?= escapar($prestamo['fecha_prestamo']) ?></p>
                            <p>Fecha de devolución: <?= escapar($prestamo['fecha_devolucion'] ?? '—') ?></p>
                        </div>
                        <span class="estado-prestamo">
                            <?= escapar($prestamo['estado']) ?>
                        </span>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>
