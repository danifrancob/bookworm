<?php
require_once __DIR__ . '/../componentes/catalogo.php';

$usuario = $_SESSION['usuario'] ?? null;
$aviso = aviso_actual();
$documentos = [];
$errorCarga = null;

try {
    $documentos = ControladorDocumento::listar();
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
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/aplicacion.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentacion/js/documentos.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentacion/js/prestamos.js')) ?>" defer></script>
</head>
<body class="pagina-catalogo">
    <header class="navegacion-marca">
        <a class="marca" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logotipos/logotipo-bookworm-pluma-marron.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('inicio')) ?>">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>" aria-current="page">Catálogo</a>
            <?php if ($usuario): ?>
                <a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a>
                <a href="<?= escapar(url('usuarios')) ?>">Mi perfil</a>
                <form method="post" action="<?= escapar(url('cerrar_sesion')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                    <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                    <button class="enlace-texto" type="submit">Salir</button>
                </form>
            <?php else: ?>
                <a href="<?= escapar(url('inicio_sesion')) ?>">Iniciar sesión</a>
            <?php endif; ?>
        </nav>
    </header>

    <main class="contenido-catalogo">
        <?php if ($aviso): ?>
            <p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <section class="encabezado-pagina">
            <p class="texto-antetitulo">ESTANTERÍA DIGITAL</p>
            <h1>Catálogo</h1>
            <p>Encuentra tu próxima historia.</p>
            <label class="cuadro-busqueda" for="buscar-documentos">
                <span>Buscar por título o autor</span>
                <input id="buscar-documentos" type="search" data-buscar-documentos>
            </label>
        </section>

        <?php if ($errorCarga !== null): ?>
            <p class="estado-vacio" role="status"><?= escapar($errorCarga) ?></p>
        <?php else: ?>
            <?php pintar_documentos($documentos); ?>
        <?php endif; ?>
    </main>
</body>
</html>
