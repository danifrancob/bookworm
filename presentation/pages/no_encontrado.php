<?php
declare(strict_types=1);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Página no encontrada · Bookworm</title>
    <link rel="stylesheet" href="<?= escapar(url_recurso('presentation/css/styles.css')) ?>">
</head>
<body class="not-found-page">
    <main class="not-found-card">
        <p class="eyebrow">404</p>
        <h1>No encontramos esa página.</h1>
        <a class="button button-brown" href="<?= escapar(url('dashboard')) ?>">Volver al inicio</a>
    </main>
</body>
</html>
