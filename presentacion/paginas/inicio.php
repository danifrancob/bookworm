<?php
require_once __DIR__ . '/../componentes/catalogo.php';

$usuario = $_SESSION['usuario'] ?? null;
$aviso = aviso_actual();
$documentos = [];
$errorCarga = null;

try {
    $documentos = ControladorDocumento::listar();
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
    <meta name="descripcion" content="Bookworm, una biblioteca digital comunitaria para compartir historias.">
    <title>Bookworm · Biblioteca comunitaria</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
    <script src="<?= escapar(url_recurso('presentacion/js/aplicacion.js')) ?>" defer></script>
    <script src="<?= escapar(url_recurso('presentacion/js/prestamos.js')) ?>" defer></script>
</head>
<body class="pagina-inicio">
    <header class="navegacion-marca">
        <a class="marca" href="<?= escapar(url('inicio')) ?>">
            <img src="<?= escapar(url_recurso('presentacion/assets/logotipos/logotipo-bookworm-pluma-marron.png')) ?>" alt="">
            <span>Bookworm</span>
        </a>
        <nav aria-label="Navegación principal">
            <a href="<?= escapar(url('inicio')) ?>" aria-current="page">Inicio</a>
            <a href="<?= escapar(url('documentos')) ?>">Catálogo</a>
            <?php if ($usuario): ?>
                <a href="<?= escapar(url('prestamos')) ?>">Mis préstamos</a>
                <a href="<?= escapar(url('usuarios')) ?>">Mi perfil</a>
                <form method="post" action="<?= escapar(url('cerrar_sesion')) ?>" data-confirmar="¿Quieres cerrar la sesión?">
                    <input type="hidden" name="csrf" value="<?= escapar(token_csrf()) ?>">
                    <button class="enlace-texto" type="submit">Salir</button>
                </form>
            <?php else: ?>
                <a href="<?= escapar(url('inicio_sesion')) ?>">Iniciar sesión</a>
                <a href="<?= escapar(url('registro')) ?>">Crear cuenta</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>
        <?php if ($aviso): ?>
            <p class="aviso <?= escapar($aviso['tipo'] ?? 'error') ?>" role="status">
                <?= escapar($aviso['texto'] ?? '') ?>
            </p>
        <?php endif; ?>

        <section class="portada">
            <img class="fondo-portada" src="<?= escapar(url_recurso('presentacion/assets/fondos/degradado-calido-inicio.png')) ?>" alt="">
            <img class="libros-portada" src="<?= escapar(url_recurso('presentacion/assets/ilustraciones/estanteria-portada.png')) ?>" alt="">
            <img class="ventana-portada" src="<?= escapar(url_recurso('presentacion/assets/ilustraciones/ventana-biblioteca.png')) ?>" alt="">
            <div class="texto-portada">
                <h1>Una biblioteca<br>para compartir<br>historias</h1>
                <p>
                    Bookworm es una biblioteca comunitaria donde puedes descubrir
                    historias y organizar tus lecturas.
                </p>
            <a class="boton-crema" href="<?= escapar(url('documentos')) ?>">Explorar biblioteca →</a>
            </div>
        </section>

        <section class="seccion-destacados">
            <div class="encabezado-seccion">
                <div>
                    <h2>Libros destacados</h2>
                    <p>Descubre historias disponibles en nuestra comunidad.</p>
                </div>
                <a class="boton-crema" href="<?= escapar(url('documentos')) ?>">
                    Ver catálogo →
                </a>
            </div>

            <?php if ($errorCarga !== null): ?>
                <p class="estado-vacio" role="status"><?= escapar($errorCarga) ?></p>
            <?php else: ?>
                <?php pintar_documentos(array_slice($documentos, 0, 4)); ?>
            <?php endif; ?>
        </section>

        <section class="seccion-biblioteca">
            <img src="<?= escapar(url_recurso('presentacion/assets/ilustraciones/estanteria-biblioteca.png')) ?>" alt="Estantería de una biblioteca">
            <div>
                <h2>Crea tu biblioteca personal</h2>
                <p>Encuentra una lectura y consulta tus préstamos desde tu cuenta.</p>
                <a class="boton-marron" href="<?= escapar(url('prestamos')) ?>">Ver mis préstamos →</a>
            </div>
        </section>
    </main>

    <footer class="pie-pagina">
        <p>© <?= date('Y') ?> Bookworm. Una biblioteca para compartir historias.</p>
    </footer>
</body>
</html>
