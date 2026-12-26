<?php
$presentacion = $baseUrl . '/presentacion';
$escaparAtributo = static fn (string $valor): string => htmlspecialchars($valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Bookworm, una biblioteca digital comunitaria para compartir historias.">
    <meta name="csrf-token" content="<?= $escaparAtributo($csrfToken) ?>">
    <title>Bookworm</title>
    <link rel="stylesheet" href="<?= $escaparAtributo($presentacion) ?>/css/styles.css?v=<?= filemtime(__DIR__ . '/../css/styles.css') ?>">
</head>
<body>
    <div
        id="app"
        data-server-rendered="true"
        data-page="<?= $escaparAtributo($page) ?>"
        data-base-url="<?= $escaparAtributo($baseUrl) ?>"
        data-entry-url="<?= $escaparAtributo($entryUrl) ?>"
        data-authenticated="<?= $isAuthenticated ? 'true' : 'false' ?>"
        data-user-name="<?= $escaparAtributo($userName) ?>"
        data-user-email="<?= $escaparAtributo($userEmail) ?>"
        data-user-registered="<?= $escaparAtributo($userRegisteredAt) ?>"
        data-user-genres="<?= $escaparAtributo(is_string($userGenres) ? $userGenres : '[]') ?>"
    ><?php require __DIR__ . '/contenido.php'; ?></div>
    <script src="<?= $escaparAtributo($presentacion) ?>/js/app.js?v=<?= filemtime(__DIR__ . '/../js/app.js') ?>" defer></script>
</body>
</html>
