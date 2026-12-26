<!doctype html>
<html lang="es">
<head>
  <?php
  $basePath = app_base_path();
  $presentationPath = $basePath . '/presentacion';
  ?>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Bookworm, una biblioteca digital comunitaria para compartir historias.">
  <meta name="csrf-token" content="<?= $csrfToken ?>">
  <title>Bookworm</title>
  <link rel="stylesheet" href="<?= htmlspecialchars($presentationPath, ENT_QUOTES, 'UTF-8') ?>/estilos/estilos.css?v=<?= filemtime(PROJECT_ROOT . '/presentacion/css/estilos.css') ?>">
  <style>
    button,input { font: inherit; }
    button { cursor: pointer; }
    .overlay { position:fixed; inset:0; z-index:1000; display:grid; place-items:center; padding:24px; }
    .overlay-backdrop { position:absolute; inset:0; border:0; background:rgba(35,25,20,.62); }
    .search-modal { position:relative; z-index:1; width:min(620px,100%); max-height:80vh; overflow:auto; padding:32px; border-radius:18px; background:#fcf8f4; color:#4d372d; box-shadow:0 20px 70px #0005; }
    .search-modal h2 { margin:0 40px 18px 0; }
    .search-results { display:grid; gap:8px; margin-top:16px; }
    .search-results button { display:flex; align-items:center; gap:14px; padding:9px; text-align:left; border:0; border-radius:10px; background:#f4eadf; color:#4d372d; }
    .search-results img { width:48px; height:64px; object-fit:cover; }
    .search-results span { display:grid; gap:4px; }
    .search-results small { opacity:.75; }
    .close-button { position:absolute; top:14px; right:16px; border:0; background:transparent; font-size:26px; }
    .form-error { color:#9b352d; }
  </style>
</head>
<body>
  <div id="app" data-page="<?= $pageName ?>" data-base-url="<?= htmlspecialchars($basePath, ENT_QUOTES, 'UTF-8') ?>" data-authenticated="<?= $isAuthenticated ? 'true' : 'false' ?>" data-user-name="<?= $userName ?>" data-user-email="<?= $userEmail ?>" data-user-registered="<?= $userRegisteredAt ?>" data-user-genres="<?= $userGenres ?>"></div>
  <script src="<?= htmlspecialchars($presentationPath, ENT_QUOTES, 'UTF-8') ?>/javascript/aplicacion.js?v=<?= filemtime(PROJECT_ROOT . '/presentacion/js/aplicacion.js') ?>" defer></script>
</body>
</html>
