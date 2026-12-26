<?php
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página no encontrada · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentacion/css/estilos.css')) ?>">
</head>
<body class="pagina-no-encontrada">
    <main class="tarjeta-no-encontrado">
        <p class="texto-antetitulo">404</p>
        <h1>No encontramos esa página.</h1>
        <a class="boton boton-marron" href="<?= escapar(url('inicio')) ?>">Volver al inicio</a>
    </main>
</body>
</html>
